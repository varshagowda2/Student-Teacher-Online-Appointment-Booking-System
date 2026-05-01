async function loadTeacherAppointments() {
    const result = await apiRequest('/appointments');
    const container = document.getElementById('teacherAppointments');
    container.innerHTML = (result.appointments || []).map((appointment) => `
        <div class="border rounded-4 p-3 mb-3 bg-white">
            <div class="d-flex justify-content-between align-items-start">
                <div><div class="fw-semibold">${appointment.student_name}</div><div class="small text-muted">${appointment.student_email}</div><div class="small text-muted">${appointment.date} ${appointment.time}</div></div>
                <span class="badge text-bg-info status-pill">${appointment.status}</span>
            </div>
            <div class="d-flex gap-2 mt-3"><button class="btn btn-success btn-sm" onclick="updateAppointmentStatus(${appointment.id}, 'approved')">Approve</button><button class="btn btn-outline-danger btn-sm" onclick="updateAppointmentStatus(${appointment.id}, 'cancelled')">Cancel</button></div>
        </div>`).join('') || '<p class="text-muted mb-0">No appointment requests yet.</p>';
}
async function updateAppointmentStatus(appointmentId, status) {
    const result = await apiRequest('/approve-appointment', 'POST', { appointment_id: appointmentId, status });
    alert(result.message); loadTeacherAppointments();
}
async function loadTeacherMessages() {
    const result = await apiRequest('/messages');
    const container = document.getElementById('teacherMessages');
    container.innerHTML = (result.messages || []).map((message) => `
        <div class="border rounded-4 p-3 mb-3 bg-light"><div class="small text-muted">Student #${message.sender_id} | ${message.timestamp}</div><div>${message.message}</div></div>`).join('') || '<p class="text-muted mb-0">No student messages found.</p>';
}
document.addEventListener('DOMContentLoaded', () => {
    loadTeacherAppointments(); loadTeacherMessages();
    const slotForm = document.getElementById('slotForm');
    if (slotForm) {
        slotForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const result = await apiRequest('/teacher/slots', 'POST', Object.fromEntries(new FormData(slotForm).entries()));
            showAlert('slotAlert', result.success ? 'success' : 'danger', result.message || 'Unable to create slot.');
            if (result.success) slotForm.reset();
        });
    }
});
