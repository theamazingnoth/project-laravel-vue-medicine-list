// create a form to create a new med
@vite('resources/js/app.js')
<template>
    <div class="p-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold mb-4">Create Medicine</h1>
        <p>This is the create page for a new med.</p>
    </div>
    <div class="p-6 border-b border-gray-200">
        <form action="/api/meds" method="POST">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-bold mb-2">Name</label>
                <input type="text" id="name" name="name" class="bg-white shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-bold mb-2">Description</label>
                <textarea id="description" name="description" class="bg-white shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
            </div>
            <div class="mb-4">
                <label for="dosage" class="block text-gray-700 font-bold mb-2">Dosage</label>
                <input type="text" id="dosage" name="dosage" class="bg-white shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="frequency" class="block text-gray-700 font-bold mb-2">Frequency</label>
                <input type="text" id="frequency" name="frequency" class="bg-white shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Create</button>
            </div>
        </form>
    </div>
</template>

<script>
export default {
    name: 'MedsCreate',
};
</script>
<style scoped>
</style>