// ดึง element
const form = document.querySelector("form");
const popup = document.getElementById("popup");
const confirmBtn = document.getElementById("confirmBtn");
const cancelBtn = document.getElementById("cancelBtn");

// preview elements
const previewName = document.getElementById("preview-name");
const previewContact = document.getElementById("preview-contact");
const previewUrgent = document.getElementById("preview-urgent");
const previewRoom = document.getElementById("preview-room");
const previewProgram = document.getElementById("preview-program");
const previewDevice = document.getElementById("preview-device");
const previewDetail = document.getElementById("preview-detail");
const previewImage = document.getElementById("preview-image");

// อัปโหลดรูป
const uploadInput = document.getElementById("upload");

uploadInput.addEventListener("change", function () {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            previewImage.src = e.target.result;
        };
        reader.readAsDataURL(file);
    } else {
        previewImage.src = ""; // ถ้าไม่ได้เลือกไฟล์
    }
});

// เมื่อ submit ฟอร์ม → แสดง popup ก่อน
form.addEventListener("submit", function (e) {
    e.preventDefault();

    // ดึงค่าจาก input / select / datalist
    const name = form.querySelector('input[placeholder="กรอกชื่อผู้แจ้ง"]').value;
    const contact = form.querySelector('input[placeholder="ไม่บังคับ"]').value;
    const urgent = form.querySelector('input[placeholder^="ปกติ"]').value;
    const roomSelect = form.querySelector("select.room").value;
    const deskSelect = form.querySelector("select.desk").value;
    const program = form.querySelector('input[list="program"]').value;
    const device = form.querySelector('input[list="hardware"]').value;
    const detail = form.querySelector('input[placeholder="ปัญหาที่พบเจอ"]').value;

    // ใส่ข้อมูลลง popup
    previewName.textContent = name;
    previewContact.textContent = contact || "-";
    previewUrgent.textContent = urgent;
    previewRoom.textContent = roomSelect + (deskSelect ? " / " + deskSelect : "");
    previewProgram.textContent = program;
    previewDevice.textContent = device;
    previewDetail.textContent = detail;

    // แสดง popup
    popup.style.display = "flex";
});

// ปุ่มยืนยัน → ส่งฟอร์มจริง
confirmBtn.addEventListener("click", function () {
    popup.style.display = "none";
    form.submit(); // ส่งฟอร์มจริง
});

// ปุ่มยกเลิก → ปิด popup
cancelBtn.addEventListener("click", function () {
    popup.style.display = "none";
});
