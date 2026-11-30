// js/iotData.js - مسؤول عن جلب بيانات IoT Data وعرضها في الصفحة

async function loadIoTData() {
  const dataSection = document.getElementById("dataSection");
  if (!dataSection) return;

  // إظهار رسالة تحميل مؤقتة
  dataSection.innerHTML = `<p style="text-align:center; padding:16px;">جاري تحميل بيانات الحساسات...</p>`;

  try {
    const response = await fetch("APi_EndPoints/get_data.php");
    const result = await response.json();

    if (!response.ok || !result.success) {
      dataSection.innerHTML = `<p style="color:#b00020; text-align:center;">${result.message || "تعذر جلب البيانات"}</p>`;
      return;
    }

    const rows = result.data;

    // إذا لم توجد بيانات بعد في الجدول
    if (!rows || rows.length === 0) {
      dataSection.innerHTML = `<p style="text-align:center; padding:16px;">لا توجد بيانات مسجلة في قاعدة البيانات حتى الآن.</p>`;
      return;
    }

    // بناء صفوف الجدول ببساطة
    let tableRowsHtml = "";
    rows.forEach((item) => {
      tableRowsHtml += `
        <tr>
          <td style="padding:8px; border:1px solid #ccc;">${item.id}</td>
          <td style="padding:8px; border:1px solid #ccc;">${item.temperature}</td>
          <td style="padding:8px; border:1px solid #ccc;">${item.humidity}</td>
          <td style="padding:8px; border:1px solid #ccc;">${item.created_at}</td>
        </tr>
      `;
    });

    // عرض الجدول داخل قسم IoT Data
    dataSection.innerHTML = `
      <div style="overflow-x:auto; margin-top:10px;">
        <table style="width:100%; border-collapse:collapse; text-align:center; font-size:15px;">
          <thead>
            <tr style="background-color:#fff2cc;">
              <th style="padding:10px; border:1px solid #ccc;">ID</th>
              <th style="padding:10px; border:1px solid #ccc;">Temperature</th>
              <th style="padding:10px; border:1px solid #ccc;">Humidity</th>
              <th style="padding:10px; border:1px solid #ccc;">Time</th>
            </tr>
          </thead>
          <tbody>
            ${tableRowsHtml}
          </tbody>
        </table>
      </div>
    `;
  } catch (error) {
    dataSection.innerHTML = `<p style="color:#b00020; text-align:center;">حدث خطأ أثناء الاتصال بـ api/get_data.php</p>`;
  }
}