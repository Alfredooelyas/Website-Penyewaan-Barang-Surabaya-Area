import './bootstrap';

import Swal from 'sweetalert2';

import DataTable from 'datatables.net-bs5';

import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';

import Chart from 'chart.js/auto';

document.querySelectorAll('.datatable').forEach((table) => {
    new DataTable(table, {
        order: []
    });
});

const { success, error } = document.body.dataset;

if (success) {
    Swal.fire('Berhasil', success, 'success');
}

if (error) {
    Swal.fire('Gagal', error, 'error');
}

document.addEventListener('submit', async (event) => {

    const form = event.target;

    if (!form.dataset.confirm) return;

    event.preventDefault();

    const result = await Swal.fire({
        title: form.dataset.confirm,
        icon: 'warning',
        showCancelButton: true
    });

    if (result.isConfirmed) {
        form.submit();
    }
});

const canvas = document.getElementById('rentalChart');

if (canvas) {

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: JSON.parse(canvas.dataset.labels),
            datasets: [{
                label: 'Jumlah sewa',
                data: JSON.parse(canvas.dataset.values)
            }]
        }
    });

}//
