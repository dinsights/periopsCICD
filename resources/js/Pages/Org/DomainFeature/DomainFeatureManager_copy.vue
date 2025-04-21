<script setup>
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';

defineProps({
    domainFeatures: Array,
});

// Form for adding a new feature
const form = useForm({
    feature_name: '',
    feature_value: '',
});

// Form for editing an existing feature
const editForm = useForm({
    id: null,
    feature_name: '',
    feature_value: '',
});

const addFeature = () => {
    form.post(route('domain-features.store'), {
        onSuccess: () => form.reset(),
    });
};

const updateFeature = () => {
    editForm.put(route('domain-features.update', editForm.id), {
        onSuccess: () => editForm.reset(),
    });
};

const deleteFeature = (id) => {
    if (confirm('Are you sure you want to delete this feature?')) {
        router.delete(route('domain-features.destroy', id));
    }
};

const startEdit = (feature) => {
    editForm.id = feature.id;
    editForm.feature_name = feature.feature_name;
    editForm.feature_value = feature.feature_value;
};
</script>

<template>
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h1 class="text-xl font-bold mb-4">Manage Domain Features</h1>

        <!-- Add Feature Form -->
        <form @submit.prevent="addFeature" class="mb-6 flex gap-4">
            <input v-model="form.feature_name" placeholder="Feature Name" class="p-2 border rounded w-1/3">
            <input v-model="form.feature_value" placeholder="Feature Value" class="p-2 border rounded w-1/3">
            <button type="submit" class="p-2 bg-blue-500 text-white rounded">Add Feature</button>
        </form>

        <!-- Feature List Table -->
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">Feature Name</th>
                    <th class="p-2 border">Feature Value</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="feature in domainFeatures" :key="feature.id" class="border">
                    <td class="p-2 border">{{ feature.feature_name }}</td>
                    <td class="p-2 border">{{ feature.feature_value }}</td>
                    <td class="p-2 border">
                        <button @click="startEdit(feature)" class="mr-2 text-blue-500">Edit</button>
                        <button @click="deleteFeature(feature.id)" class="text-red-500">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Edit Feature Modal -->
        <div v-if="editForm.id" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex justify-center items-center">
            <div class="bg-white p-6 rounded-lg shadow-md w-1/3">
                <h2 class="text-lg font-bold mb-4">Edit Feature</h2>
                <form @submit.prevent="updateFeature">
                    <input v-model="editForm.feature_name" placeholder="Feature Name" class="p-2 border rounded w-full mb-2">
                    <input v-model="editForm.feature_value" placeholder="Feature Value" class="p-2 border rounded w-full mb-4">
                    <div class="flex justify-between">
                        <button type="submit" class="p-2 bg-green-500 text-white rounded">Update</button>
                        <button @click="editForm.id = null" class="p-2 bg-gray-400 text-white rounded">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
