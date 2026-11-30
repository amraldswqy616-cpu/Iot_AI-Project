// js/categoryMapper.js - تحويل القيم الرقمية للحساسات إلى Categories حسب الـ Threshold

function mapSensorRowToCategories(row) {
  const ldr = Number(row.ldr ?? 0);
  const rain = Number(row.rain ?? 9999);
  const tm = Number(row.temperature ?? 0);
  const hum = Number(row.humidity ?? 0);
  const wind = Number(row.wind_speed ?? 0);

  // 1. Outlook
  let outlook = "";
  if (String(row.ldr) === "0" || ldr === 0) {
    outlook = "Sunny";
  } else if (rain < 3000) {
    outlook = "Rainy";
  } else {
    outlook = "Overcast";
  }

  // 2. Temperature
  let temperature = "";
  if (tm <= 5) {
    temperature = "Cool";
  } else if (tm <= 35) {
    temperature = "Mild";
  } else {
    temperature = "Hot";
  }

  // 3. Humidity
  let humidity = "";
  if (hum <= 60) {
    humidity = "Normal";
  } else {
    humidity = "High";
  }

  // 4. Windy
  let windy = "";
  if (wind <= 1500) {
    windy = "False";
  } else {
    windy = "True";
  }

  // 5. Play Golf (تبقى فارغة حتى إضافة نموذج Naive Bayes)
  const playGolf = "";

  return {
    outlook,
    temperature,
    humidity,
    windy,
    playGolf
  };
}