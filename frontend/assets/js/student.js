async function loadTeachers(query = '') {
    const result = await apiRequest(`/teachers${query ? `?${query}` : ''}`);
    const container = document.getElementById('teacherResults');
    if (!container) return;
    container.innerHTML = (result.teachers || []).map((teacher) => `
        <div class="border rounded-4 p-3 mb-3 bg-white">
            <div class="fw-semibold">${teacher.name}</div>
            <div class="small text-muted">${teacher.department} | ${teacher.subject}</div>
            <div class="small text-muted">${teacher.email} | ${teacher.phone}</div>
        </div>`).join('') || '<p class="text-muted mb-0">No teachers matched your search.</p>';
}
async function loadStudentAppointments() {
    const result = await apiRequest('/appointments');
    const container = document.getElementById('studentAppointments');
    container.innerHTML = (result.appointments || []).map((appointment) => `
        <div class="d-flex justify-content-between align-items-center border-bottom py-3">
            <div><div class="fw-semibold">${appointment.teacher_name}</div><div class="small text-muted">${appointment.department} | ${appointment.subject}</div></div>
            <div class="text-end"><div>${appointment.date} ${appointment.time}</div><span class="badge text-bg-secondary status-pill">${appointment.status}</span></div>
        </div>`).join('') || '<p class="text-muted mb-0">No appointments found.</p>';
}
async function loadStudentMessages() {
    const result = await apiRequest('/messages');
    const container = document.getElementById('studentMessages');
    container.innerHTML = (result.messages || []).map((message) => `
        <div class="border rounded-4 p-3 mb-3 bg-light">
            <div class="small text-muted">From ${message.sender_role} #${message.sender_id} | ${message.timestamp}</div>
            <div>${message.message}</div>
        </div>`).join('') || '<p class="text-muted mb-0">No messages yet.</p>';
}
document.addEventListener('DOMContentLoaded', () => {
    const teacherSearchForm = document.getElementById('teacherSearchForm');
    const messageForm = document.getElementById('messageForm');
    loadTeachers();
    loadStudentAppointments();
    loadStudentMessages();
    if (teacherSearchForm) {
        teacherSearchForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            await loadTeachers(new URLSearchParams(new FormData(teacherSearchForm)).toString());
        });
    }
    if (messageForm) {
        messageForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const formData = new FormData(messageForm);
            const result = await apiRequest('/send-message', 'POST', { receiver_id: Number(formData.get('receiver_id')), receiver_role: 'teacher', message: formData.get('message') });
            alert(result.message);
            if (result.success) { messageForm.reset(); loadStudentMessages(); }
        });
    }
});
