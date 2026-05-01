async function loadAvailableSlots() {
    const result = await apiRequest('/teachers');
    const container = document.getElementById('availableSlots');
    const slots = result.slots || [];
    container.innerHTML = slots.map((slot) => `
        <div class="col-md-6 col-xl-4"><div class="slot-card h-100"><div class="small text-uppercase text-muted">${slot.department}</div><div class="h5 mb-1">${slot.teacher_name}</div><div class="mb-2">${slot.subject}</div><div class="small text-muted mb-3">${slot.slot_date} at ${slot.slot_time}</div><button class="btn btn-primary w-100" onclick="bookSlot(${slot.id})">Book This Slot</button></div></div>`).join('') || '<p class="text-muted mb-0">No slots available right now.</p>';
}
async function bookSlot(slotId) {
    const result = await apiRequest('/book-appointment', 'POST', { slot_id: slotId });
    showAlert('bookingAlert', result.success ? 'success' : 'danger', result.message || 'Unable to book appointment.');
    if (result.success) loadAvailableSlots();
}
document.addEventListener('DOMContentLoaded', loadAvailableSlots);
