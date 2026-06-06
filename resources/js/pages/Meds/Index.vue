@vite('resources/js/app.js')
<template>
    <div class="p-6 bg-black border-b border-gray-200">
        <h1 class="text-2xl font-bold mb-4">Meds Index</h1>
        <p>This is the index page for meds.</p>
    </div>
    <div class="p-6 bg-black border-b border-gray-200">
        <a :href="`/meds/create`" class="text-blue-500 hover:underline">Create Medicine</a>
        <h2 class="text-xl font-bold mb-4">List of Meds</h2>
        <table class="min-w-full divide-y divide-gray-200">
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
</template>
<script>
 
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
                fetch(`/meds/${id}`, {
                    method: 'DELETE',
                    //headers: {
                        //'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    //},
                })
                .then(response => {
                    if (response.ok) {
                        this.meds = this.meds.filter(med => med.id !== id);
                    } else {
                        console.error('Failed to delete med');
                    }
                })
                .catch(error => {
                    console.error('Error deleting med:', error);
                });
            }
        },
    },
};

</script>


<style scoped>

</style>