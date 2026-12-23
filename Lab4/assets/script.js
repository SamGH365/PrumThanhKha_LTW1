function deleteStudent(id) {
    const numericId = Number(id);
    if (!Number.isInteger(numericId) || numericId <= 0) {
        return false;
    }

    if (!confirm("Bạn có chắc chắn muốn xóa sinh viên này không?")) {
        return false;
    }

    const form = document.createElement("form");
    form.method = "POST";
    form.action = "student_delete.php";
    form.style.display = "none";

    const input = document.createElement("input");
    input.type = "hidden";
    input.name = "id";
    input.value = String(numericId);

    form.appendChild(input);
    (document.body || document.documentElement).appendChild(form);
    form.submit();

    return false;
}