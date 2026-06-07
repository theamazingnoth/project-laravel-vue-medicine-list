@vite('resources/js/app.js')
<template>
    <div class="p-6 bg-black border-b border-gray-200">
        <h1 class="text-2xl font-bold mb-4">Meds Index</h1>
        <p>This is the index page for meds.</p>
        <a :href="`/meds/create`" class="text-blue-500 hover:underline">Create Medicine</a>
    </div>
    <div class="p-6 bg-black border-b border-gray-200">
        <h2 class="text-xl font-bold mb-4">List of Meds</h2>
        <table ref="pdfTable"class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dosage</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Frequency</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Delete</th>
                    
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="med in meds" :key="med.id">
                    <td class="px-6 py-4 whitespace-nowrap text-black">{{ med.name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-black">{{ med.description }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-black">{{ med.dosage }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-black">{{ med.frequency }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button @click="deleteMed(med.id)" class="text-red-500 hover:underline">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <button 
      @click="exportToPDF"
        class="mt-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
    >
        Download PDF
    </button>
</template>
<script>
import html2pdf from 'html2pdf.js';
 
export default {
    name: 'MedsIndex',
    data() {
        return {
            meds: [],
        };
    },
    mounted() {
        fetch('/api/meds')
            .then(response => response.json())
            .then(data => {
                this.meds = data;
            })
            .catch(error => {
                console.error('Error fetching meds:', error);
            });
    },
    methods: {
        deleteMed(id) {
            if (confirm('Are you sure you want to delete this med?')) {
                fetch(`/api/meds/${id}`, {
                    method: 'DELETE',
                    //headers: {
                        //'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    //},
                })
                .then(response => {
                    if (response.ok) {
                        this.meds = this.meds.filter(med => med.id !== id);
                    } else {
                        alert('Failed to delete med');
                        console.error('Failed to delete med');
                    }
                })
                .catch(error => {
                    console.error('Error deleting med:', error);
                });
            }
        },
        exportToPDF() {
            const element = this.$refs.pdfTable;
            // remove the last column (Delete) from the PDF export
            const headers = element.querySelectorAll('th');
            headers[headers.length - 1].remove();
            const rows = element.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                cells[cells.length - 1].remove();
            });
      
            const options = {
                margin: 10,
                filename: 'Medicine-List-' + new Date().toISOString().slice(0, 10) + '.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
    
            html2pdf().set(options).from(element).save();
        }
    },
};

</script>


<style scoped>

</style>