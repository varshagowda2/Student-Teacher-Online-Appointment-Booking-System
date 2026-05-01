(function () {
    const app = angular.module('adminApp', []);
    app.controller('AdminDashboardController', ['$http', function ($http) {
        const vm = this;
        vm.cards = [];
        vm.pendingStudents = [];
        vm.teachers = [];
        vm.appointments = [];
        vm.teacherForm = {};
        vm.loadDashboard = function () {
            $http.get(`${API_BASE}/admin/dashboard`, { withCredentials: true }).then(function (response) {
                const data = response.data;
                vm.cards = [
                    { label: 'Students', value: data.summary.students },
                    { label: 'Teachers', value: data.summary.teachers },
                    { label: 'Appointments', value: data.summary.appointments },
                    { label: 'Pending Approval', value: data.summary.pending_students },
                ];
                vm.pendingStudents = data.pending_students;
                vm.teachers = data.teachers;
                vm.appointments = data.appointments;
            });
        };
        vm.saveTeacher = function () {
            const method = vm.teacherForm.id ? 'PUT' : 'POST';
            const url = vm.teacherForm.id ? `${API_BASE}/admin/teachers?id=${vm.teacherForm.id}` : `${API_BASE}/admin/teachers`;
            $http({ method, url, data: vm.teacherForm, withCredentials: true }).then(function () { vm.resetTeacherForm(); vm.loadDashboard(); });
        };
        vm.editTeacher = function (teacher) { vm.teacherForm = angular.copy(teacher); vm.teacherForm.password = ''; };
        vm.deleteTeacher = function (id) { $http.delete(`${API_BASE}/admin/teachers?id=${id}`, { withCredentials: true }).then(function () { vm.loadDashboard(); }); };
        vm.updateStudent = function (studentId, status) { $http.post(`${API_BASE}/admin/students/status`, { student_id: studentId, status: status }, { withCredentials: true }).then(function () { vm.loadDashboard(); }); };
        vm.resetTeacherForm = function () { vm.teacherForm = {}; };
        vm.logout = function () { logout(); };
        vm.loadDashboard();
    }]);
})();
