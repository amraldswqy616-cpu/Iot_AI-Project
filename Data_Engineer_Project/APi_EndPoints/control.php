<?php
// api/control.php - قراءة وتحديث جدول iotcontrol (بدون عمود id أو أعمدة إضافية)

header("Content-Type: application/json; charset=utf-8");
require_once "db.php";

$method = $_SERVER["REQUEST_METHOD"];

// ضمان وجود صف واحد فقط إذا كان جدول iotcontrol فارغاً
function ensureSingleControlRow(mysqli $conn): void
{
    $check = $conn->query("SELECT COUNT(*) AS cnt FROM iotcontrol");
    if ($check) {
        $row = $check->fetch_assoc();
        $count = isset($row["cnt"]) ? (int)$row["cnt"] : 0;
        if ($count === 0) {
            $conn->query("INSERT INTO iotcontrol (Control, RGBLED, AIpred) VALUES ('0', NULL, NULL)");
        }
    }
}

// قراءة الحالة الحالية (مفيد لملف Arduino / ESP)
if ($method === "GET") {
    ensureSingleControlRow($conn);

    $sql = "SELECT Control, RGBLED, AIpred FROM iotcontrol LIMIT 1";
    $result = $conn->query($sql);

    if (!$result) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "خطأ في قراءة iotcontrol: " . $conn->error
        ]);
        $conn->close();
        exit;
    }

    $state = $result->fetch_assoc();
    echo json_encode([
        "success" => true,
        "state" => $state
    ]);
    $conn->close();
    exit;
}

// السماح فقط بطلب POST لتحديث الحالة
if ($method !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
    $conn->close();
    exit;
}

$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);
$command = isset($data["command"]) ? strtoupper(trim($data["command"])) : "";

ensureSingleControlRow($conn);

if (in_array($command, ["RED", "GREEN", "BLUE"], true)) {
    // تحكم يدوي من الداشبورد: Control = '0' وتحديد RGBLED
    $control = "0";
    $rgbLed = $command;

    $stmt = $conn->prepare("UPDATE iotcontrol SET Control = ?, RGBLED = ? LIMIT 1");
    $stmt->bind_param("ss", $control, $rgbLed);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "فشل تحديث اللون: " . $stmt->error
        ]);
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();

    echo json_encode([
        "success" => true,
        "command" => $command,
        "state" => [
            "Control" => $control,
            "RGBLED" => $rgbLed,
            "AIpred" => null
        ],
        "message" => "تم تحديث iotcontrol: Control = 0 ، RGBLED = {$rgbLed}"
    ]);
} elseif ($command === "AI_PREDICTION") {
    // تحكم عبر نموذج الذكاء الاصطناعي: Control = '1'
    $control = "1";
    $aiPred = "Play"; // يمكن ربطها بنتيجة Naive Bayes (Play / Not Play) لاحقاً

    $stmt = $conn->prepare("UPDATE iotcontrol SET Control = ?, AIpred = ? LIMIT 1");
    $stmt->bind_param("ss", $control, $aiPred);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "فشل تحديث وضع AI: " . $stmt->error
        ]);
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();

    echo json_encode([
        "success" => true,
        "command" => $command,
        "state" => [
            "Control" => $control,
            "RGBLED" => null,
            "AIpred" => $aiPred
        ],
        "message" => "تم تحديث iotcontrol: Control = 1 ، AIpred = {$aiPred}"
    ]);
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "أمر غير صالح"
    ]);
}

$conn->close();