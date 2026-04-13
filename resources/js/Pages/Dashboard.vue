<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { watch, ref } from 'vue';

const showForm = ref(false)
const selectedId = ref(null)
const deleteId = ref(null)
const showModal = ref(false)
const showSuccessModal = ref(false)
const successMessage = ref('')
const search = ref('')
const status = ref('')

defineProps({
    tableHeaders: Array,
    activities: Object,
    filter: Object
})

const form = useForm({
    activity_name: '',
    barangay: '',
    date: '',
    status:''
})

const openForm = () => {
    showForm.value = true
    form.reset()
    selectedId.value = null
}

const closeForm = () => {
    showForm.value = false
    form.reset()
    selectedId.value = null
}

watch([search, status], ([searchValue, statusValue]) => {
    router.get('/dashboard', {
        search: searchValue,
        status: statusValue
    }, {
        preserveState: true,
        replace: true
    })
})

const submit = () => {
    if(selectedId.value !== null) {
        form.put(`/activities/${selectedId.value}`, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            showForm.value = false
            selectedId.value = null
        }
    })
    } else {
        form.post('/activities', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            showForm.value = false
        }
    })
    }
}

const editActivity = (activity) => {
    showForm.value = true
    form.activity_name = activity.activity_name
    form.barangay = activity.barangay
    form.date = activity.date
    form.status = activity.status

    selectedId.value = activity.id
}

const deleteActivity = (id) => {
    showModal.value = true
    deleteId.value = id
}

const confirmDelete = () => {
    form.delete(`/activities/${deleteId.value}`, {
        preserveScroll: true,
        onSuccess: () => {
            showModal.value = false
            deleteId.value = null

            successMessage.value = 'Activity deleted successfully!'
            showSuccessModal.value = true
        }
    })
}

</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <h1 class="text-xl text-black font-bold">CEAC Activities</h1>

                            <button
                                type="button"
                                @click="openForm"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                            > Add activity 
                            </button>
                        </div>

                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4 mt-4">

                            <!-- SEARCH -->
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search activities..."
                                class="w-full md:w-1/3 p-2 border border-gray-300 rounded text-gray-700 focus:border-blue-500 focus:ring-blue-500"
                            />

                            <!-- STATUS FILTER -->
                            <select
                                v-model="status"
                                class="w-full md:w-1/4 p-2 border border-gray-300 rounded text-gray-700 focus:border-blue-500 focus:ring-blue-500"
                            >
                                <option value="">All Status</option>
                                <option value="planned">Planned</option>
                                <option value="done">Done</option>
                            </select>

                        </div>

                        <!-- TABLE -->
                        <table class="min-w-full border border-gray-300 border-collapse text-center mt-4">
                            <thead>
                                <tr>
                                    <th v-for="header in tableHeaders" :key="header" class="border border-gray-300 py-2">{{ header }}</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr v-for="activity in activities" :key="activity.index">
                                    <td class="border border-gray-300 p-2">{{ activity.activity_name }}</td>
                                    <td class="border border-gray-300 p-2">{{ activity.barangay }}</td>
                                    <td class="border border-gray-300">{{ activity.date }}</td>
                                    <td class="border border-gray-300 p-2">{{ activity.status }}</td>
                                    <td class="border border-gray-300 p-2 flex gap-2 justify-center">
                                        <button @click="editActivity(activity)" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Edit</button>
                                         <button
                                            type="button"
                                            @click="deleteActivity(activity.id)"
                                            class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600"
                                        >
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- CREATE / EDIT MODAL -->
                <div
                    v-if="showForm"
                    class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
                >
                    <div class="bg-white w-[400px] p-6 rounded shadow-lg space-y-4">

                        <h2 class="text-lg font-bold text-gray-800">
                            {{ selectedId ? 'Update Activity' : 'Create Activity' }}
                        </h2>

                        <!-- Activity Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Activity Name
                            </label>
                            <input
                                v-model="form.activity_name"
                                type="text"
                                placeholder="Enter activity name"
                                class="w-full p-2 border border-gray-300 rounded text-gray-700 focus:border-blue-500 focus:ring-blue-500"
                            />
                            <div v-if="form.errors.activity_name" class="text-red-500 text-sm">
                                {{ form.errors.activity_name }}
                            </div>
                        </div>

                        <!-- Barangay -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Barangay
                            </label>
                            <input
                                v-model="form.barangay"
                                type="text"
                                placeholder="Enter barangay"
                                class="w-full p-2 border border-gray-300 rounded text-gray-700 focus:border-blue-500 focus:ring-blue-500"
                            />
                            <div v-if="form.errors.barangay" class="text-red-500 text-sm">
                                {{ form.errors.barangay }}
                            </div>
                        </div>

                        <!-- Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Date
                            </label>
                            <input
                                v-model="form.date"
                                type="date"
                                class="w-full p-2 border border-gray-300 rounded text-gray-700 focus:border-blue-500 focus:ring-blue-500"
                            />
                            <div v-if="form.errors.date" class="text-red-500 text-sm">
                                {{ form.errors.date }}
                            </div>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Status
                            </label>
                            <select
                                v-model="form.status"
                                class="w-full p-2 border border-gray-300 rounded text-gray-700 focus:border-blue-500 focus:ring-blue-500"
                            >
                                <option value="">Select Status</option>
                                <option value="planned">Planned</option>
                                <option value="done">Done</option>
                            </select>
                            <div v-if="form.errors.status" class="text-red-500 text-sm">
                                {{ form.errors.status }}
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end space-x-2 pt-2">
                            <button
                                type="button"
                                @click="closeForm"
                                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600"
                            >
                                Cancel
                            </button>

                            <button
                                type="button"
                                @click="submit"
                                :disabled="form.processing"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {{ form.processing ? 'Processing...' : (selectedId ? 'Update' : 'Submit') }}
                            </button>
                        </div>

                    </div>
                </div>

                <!-- DELETE CONFIRM MODAL -->
                <div v-if="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div class="bg-white w-[400px] p-6 rounded shadow-lg space-y-4">
                        <h2>Are you sure you want to delete this user?</h2>
                        <!-- Buttons -->
                        <div class="flex justify-end space-x-2 pt-2">

                        <button
                                type="button"
                                @click="showModal = false"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                            >
                                Cancel
                            </button>
                            <button
                                type="button"
                                @click="confirmDelete"
                                :disabled="form.processing"
                                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600"
                            >
                                {{ form.processing ? 'Deleting...' : 'Yes, Delete' }}
                            </button>
                        </div>
                    </div>
                    </div>
            
                <!-- DELETE SUCCESS MODAL -->
                <div
                    v-if="showSuccessModal"
                    class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
                >
                    <div class="bg-white w-[350px] p-6 rounded shadow-lg text-center space-y-4">

                        <div class="text-green-600 text-3xl">
                            ✓
                        </div>

                        <h2 class="text-lg font-bold text-gray-800">
                            Success
                        </h2>

                        <p class="text-gray-600">
                            {{ successMessage }}
                        </p>

                        <button
                            @click="showSuccessModal = false"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                        >
                            OK
                        </button>

                    </div>
                </div>
            
            </div>
        </div>
    </AuthenticatedLayout>
</template>
