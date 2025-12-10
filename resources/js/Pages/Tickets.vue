<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import Textarea from '@/Components/Textarea.vue';
import Dropdown from '@/Components/Forms/Dropdowns/Tickets/Dropdown.vue';
import ImageUpload from '@/Components/Tickets/ImageUpload.vue';
import { useToast } from '@/Composables/Toast';
import { reactive, ref } from 'vue';
import { X } from 'lucide-vue-next';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const { success, error } = useToast()
const imageKey = ref(0);

const form = reactive({
    title: '',
    description: '',
    status: 'OPEN',
    assignee_id: null,
    image: null,
    category: null,
    classification: null,
    service_type: null,
    severity: null,
    reporter_id: 4,
    reporter_name: '',
    reporter_email: '',
    reporter_department: ''
})
const processing = ref(false);
const errors = ref({});
const successAlert = ref(false);

const submit = async () => {
    processing.value = true;
    errors.value = {};

    try {
        // Build multipart/form-data
        let formData = new FormData();
        Object.keys(form).forEach(key => {
            if (form[key] !== null) {
                formData.append(key, form[key]);
            }
        });

        const response = await axios.post(
            '/api/v1/public/tickets/create',
            formData,
            {
                headers: {
                    'Content-Type': 'multipart/form-data',
                    'X-Inertia': 'false',
                }
            }
        );

        success('Ticket Created', response.data.message);
        successAlert.value = true;
        resetForm();

    } catch (err) {
        console.log("ERR:", err);

        if (err.response && err.response.status === 422) {
            errors.value = err.response.data.errors;

            const first = Object.values(err.response.data.errors)[0][0];
            error("Validation Failed", first);
        } else {
            error("Error", "Something went wrong while creating the ticket.");
        }

    } finally {
        processing.value = false;
    }
};

const closeSuccessAlert = () => {
    successAlert.value = false;
};

const resetForm = () => {
    form.title = '';
    form.description = '';
    form.status = 'OPEN';
    form.assignee_id = null;
    form.image = null;
    form.category = null;
    form.classification = null;
    form.service_type = null;
    form.severity = null;
    form.reporter_name = '';
    form.reporter_email = '';
    form.reporter_department = '';
    imageKey++;
};

</script>

<template>
    <Head title="Create Ticket" />


    <div class="grid grid-cols-1 lg:grid-cols-12 min-h-screen">

        <!-- Left Column - Image (8 columns) -->
        <div class="hidden lg:block lg:col-span-4 bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-slate-900">
            <div class="flex justify-center h-full p-12">
                <!-- items-center -->
                <div class="text-center sticky">
                    <img
                        src="/assets/images/background.png"
                        alt="Illustration"
                        class="w-full max-w-3xl h-1/2 rounded-xl mx-auto object-cover"
                    />
                    <h2 class="mt-8 text-3xl font-bold text-gray-800 dark:text-white">
                        Create Support Ticket
                    </h2>
                    <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">
                        Submit your issue and our team will get back to you shortly
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Column - Form (4 columns) -->
        <div class="col-span-1 lg:col-span-8 min-h-full bg-white h-full dark:bg-gray-800 overflow-y-auto">

            <div
                v-if="successAlert"
                class="relative flex items-start sm:items-center p-4 text-sm text-green-700 rounded-md bg-green-100"
                role="alert"
            >
                <svg class="w-4 h-4 me-2 shrink-0 mt-0.5 sm:mt-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>

                <p>
                    <span class="font-medium me-1">Ticket Created!</span>
                    Your ticket has been successfully submitted.
                </p>

                <button
                    @click="closeSuccessAlert"
                    class="absolute top-2 right-2 text-green-700 hover:text-green-900"
                >
                    <X/>
                </button>
            </div>



            <div class="w-full max-w-full px-8 py-12">
                <!-- Header -->
                <div class="flex justify-between">
                    <div class="flex gap-2">
                        <Link href="/">
                            <ApplicationLogo class="h-12 fill-current text-gray-500" />
                        </Link>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                                New Ticket
                            </h1>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">
                                Fill in the details below
                            </p>
                        </div>
                    </div>
                    <div class="">
                            <Link href="/">
                                <PrimaryButton>
                                    Back
                                </PrimaryButton>
                            </Link>
                    </div>
                </div>

                <form @submit.prevent="submit" class="space-y-6 py-6">

                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 pb-3 border-b border-gray-200 dark:border-gray-700">
                            Personal & Organization Details
                        </h2>
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                            <div>
                                <InputLabel for="reporter_name" value="Name" />
                                <TextInput
                                    id="reporter_name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.reporter_name"
                                    icon="heading"
                                    placeholder="Enter your name"
                                    required
                                    autofocus
                                    autocomplete="reporter_name"
                                />
                                <InputError class="mt-2" :message="errors.reporter_name?.[0]" />
                            </div>

                            <div>
                                <InputLabel for="reporter_email" value="Email" />
                                <TextInput
                                    id="reporter_email"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.reporter_email"
                                    icon="heading"
                                    placeholder="Enter your email"
                                    required
                                    autofocus
                                    autocomplete="reporter_email"
                                />
                                <InputError class="mt-2" :message="errors.reporter_email?.[0]" />
                            </div>

                            <div>
                                <Dropdown
                                    v-model="form.reporter_department"
                                    :data="$page.props.ticket_form_options.departments"
                                    :error="errors.departments?.[0]"
                                    label="Department"
                                    placeholder="Select your department"
                                />
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 pb-3 border-b border-gray-200 dark:border-gray-700">
                                Basic Information
                            </h2>
                            <div class="space-y-4">
                                <div>
                                    <InputLabel for="title" value="Title" />
                                    <TextInput
                                        id="title"
                                        type="text"
                                        class="mt-1 block w-full"
                                        v-model="form.title"
                                        icon="heading"
                                        placeholder="Enter ticket title"
                                        required
                                        autofocus
                                        autocomplete="title"
                                    />
                                    <InputError class="mt-2" :message="errors.title?.[0]" />
                                </div>

                                <div>
                                    <InputLabel for="description" value="Description" />
                                    <Textarea
                                        id="description"
                                        class="mt-1 block w-full"
                                        v-model="form.description"
                                        placeholder="Enter ticket description"
                                        rows="4"
                                    />
                                    <InputError class="mt-2" :message="errors.description?.[0]" />
                                </div>
                            </div>

                            <h2 class="py-6 text-lg font-semibold text-gray-900 dark:text-white mb-4 pb-3 border-b border-gray-200 dark:border-gray-700">
                                Assignment
                            </h2>
                            <div class="space-y-4">
                                <Dropdown
                                    v-model="form.assignee_id"
                                    :data="$page.props.assignees"
                                    :error="errors.assignee_id?.[0]"
                                    label="Assignee"
                                    placeholder="Select Assignee"
                                />
                                <div>
                                    <InputLabel value="Status" />
                                    <div class="mt-2 px-4 py-2 bg-gray-50 dark:bg-slate-900 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-500 dark:text-gray-400">
                                        Open (Default)
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="">
                            <!-- Classification & Priority -->
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 pb-3 border-b border-gray-200 dark:border-gray-700">
                                Classification & Priority
                            </h2>
                            <div class="grid grid-cols-1 gap-4">
                                <Dropdown
                                    v-model="form.category"
                                    :data="$page.props.ticket_form_options.categories"
                                    :error="errors.category?.[0]"
                                    label="Category"
                                    placeholder="Select Category"
                                />

                                <Dropdown
                                    v-model="form.classification"
                                    :data="$page.props.ticket_form_options.classifications"
                                    :error="errors.classification?.[0]"
                                    label="Classification"
                                    placeholder="Select Classification"
                                />

                                <Dropdown
                                    v-model="form.service_type"
                                    :data="$page.props.ticket_form_options.service_types"
                                    :error="errors.service_type?.[0]"
                                    label="Service Type"
                                    placeholder="Select Service Type"
                                />

                                <Dropdown
                                    v-model="form.severity"
                                    :data="$page.props.ticket_form_options.severities"
                                    :error="errors.severity?.[0]"
                                    label="Severity"
                                    placeholder="Select Severity"
                                />
                            </div>

                            <h2 class="py-6 text-lg font-semibold text-gray-900 dark:text-white mb-4 pb-3 border-b border-gray-200 dark:border-gray-700">
                                Attachment
                            </h2>
                            <ImageUpload :key="imageKey" @image="(e) => { form.image = e; }" />
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end gap-3">
                        <Link
                            href="/"
                            class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                        >
                            Cancel
                        </Link>
                        <PrimaryButton :disabled="processing" class="px-8">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            {{ processing ? "Creating Ticket..." : "Create Ticket" }}
                        </PrimaryButton>
                    </div>

                </form>
            </div>
        </div>

    </div>
</template>
