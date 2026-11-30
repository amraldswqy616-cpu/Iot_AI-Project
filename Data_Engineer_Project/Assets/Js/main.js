// js/main.js - نقطة البداية لتشغيل منطق الصفحة

document.addEventListener("DOMContentLoaded", () => {
  initTabs(() => {
    loadIoTData();
  });
});