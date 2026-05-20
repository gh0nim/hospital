<script>
import InputText from 'primevue/inputtext';
import Message from 'primevue/message';
import Select from 'primevue/select';
import MultiSelect from 'primevue/multiselect';


import { Form } from '@primevue/forms';

import axios from 'axios';
import Toast from 'primevue/toast';


export default {
    components: {
        InputText,
        Message,
        Form,
        Toast,
        Select,
        MultiSelect
    },
    data() {
        return {

            initialValues: {
                doctor_name: '',
                doctor_email: '',
                doctor_phone: '',
                doctor_password: '',
                doctor_section: '',
                doctor_status: '',
                doctor_image: '',
                appointments: ''
            },
            status: [
                { name: 'enabled', code: 1 },
                { name: 'disabled', code: 0 },
            ],

            selectedDays: null,
            items: [],

            days: [
                { name: 'Saterday', code: 'Sat' },
                { name: 'Sunday', code: 'Sun' },
                { name: 'Monday', code: 'Mon' },
                { name: 'Tuesday', code: 'Tus' },
                { name: 'Wednesday', code: 'Wed' },
                { name: 'Thursday', code: 'Thu' },
                { name: 'Friday', code: 'Fri' },
            ],
            imageSrc: null,
            OutputData: ''
        };
    },

    mounted() {
        this.getSection();
    },
    methods: {
        resolver: ({ values }) => {
            const errors = {};

            if (!values.doctor_name) {
                errors.doctor_name = [{ message: 'name is required.' }];
            }

            if (!values.doctor_phone) {
                errors.doctor_phone = [{ message: 'phone is required.' }];
            }

            if (!values.doctor_email) {
                errors.doctor_email = [{ message: 'mail is required.' }];
            }

            if (!values.doctor_image) {
                errors.doctor_image = [{ message: 'image is required.' }];
            }

            if (!values.doctor_password) {
                errors.doctor_password = [{ message: 'password is required.' }];
            }


            if (!values.doctor_section) {
                errors.doctor_section = [{ message: 'section is required.' }];
            }

            if (!values.doctor_status) {
                errors.doctor_status = [{ message: 'status is required.' }];
            }

            if (!values.appointments) {
                errors.appointments = [{ message: 'appointments is required.' }];
            }


            return {
                errors
            };
        },

        async onFormSubmit({ valid }) {
            if (valid) {
                this.$toast.add({ severity: 'success', summary: 'Form is submitted.', detail: 'doctor created successfully', life: 5000 });

                // Submit form data to the Laravel route via POST request
                await axios.post('http://127.0.0.1:8000/api/doctors/create', this.initialValues)
                    .then(response => {
                        this.OutputData = response.data; //form data show
                        window.location = 'http://127.0.0.1:8000/en/doctors';
                    });
            }
        },
        getSection() {

            axios.get('http://127.0.0.1:8000/api/sections')
                .then(response => {
                    this.items = response.data.map(section => ({
                        ...section,
                        selected: false // Initialize selected property
                    }));
                    this.error = null; // Reset error on successful fetch
                })
                .catch(error => {
                    this.error = 'Failed to load sections. Please try again later.'; // Set error message
                });
        },

        previewImage(event) {
            const file = event.target.files[0];
            // Get the first selected file
            if (file && file.type.startsWith("image/")) {
                const reader = new FileReader();
                // Set up the reader to update imageSrc when the file is loaded
                reader.onload = (e) => {
                    this.imageSrc = e.target.result; // Set the imageSrc to the file data URL
                };

                // Read the selected file as a Data URL (base64 encoding)
                reader.readAsDataURL(file);
            } else {
                alert("Please select a valid image file.");
            }
        },

    }
};

</script>

<template>
    {{ OutputData }}

    <div class="card flex justify-center mr-5" style="padding-right:130px ;">

        <Form v-slot="$form" :initialValues :resolver :validateOnValueUpdate="false" :validateOnBlur="true"
            @submit="onFormSubmit" class="flex flex-col gap-4 w-full sm:w-56">
            <Toast />

            <div class="flex flex-col gap-1 d-flex justify-content-between" >
                <InputText v-model="initialValues.doctor_name" name="doctor_name" type="text" placeholder="Name" />
                <InputText v-model="initialValues.doctor_phone" name="doctor_phone" type="number" placeholder="Phone" />
            </div>
            <div class="flex flex-col gap-1 d-flex justify-content-between" >
                <Message v-if="$form.doctor_name?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_name.error.message }}</Message>
                <Message v-if="$form.doctor_phone?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_phone.error.message }}</Message>
            </div>

            <div class="flex flex-col gap-1 d-flex justify-content-between mt-3" >

                <InputText v-model="initialValues.doctor_email" name="doctor_email" type="text" placeholder="Mail" />
                <InputText v-model="initialValues.doctor_password" name="doctor_password" type="password"
                    placeholder="Password" />
            </div>
            <div class="flex flex-col gap-1 d-flex justify-content-between" >
                <Message v-if="$form.doctor_email?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_email.error.message }}</Message>

                <Message v-if="$form.doctor_password?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_password.error.message }}</Message>

            </div>



            <div class="flex flex-col gap-1 d-flex justify-content-between mt-3" >

                <Select v-model="initialValues.doctor_section" style="width: 240px;" name="doctor_section" :options="items" optionLabel="name"
                    placeholder="Select a Section" />

                <MultiSelect v-model="initialValues.appointments" :options="days" optionLabel="name" filter
                    name="appointments[]" placeholder="Select your days" :maxSelectedLabels="3"
                    class="w-full md:w-100" style="width: 250px;" />
                <Select v-model="initialValues.doctor_status" :options="status" option-label="name" name="doctor_status"
                    placeholder="Status" />
            </div>
            <div class="flex flex-col gap-1 d-flex justify-content-between" >

                <Message v-if="$form.doctor_section?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_section.error.message }}</Message>
                <Message v-if="$form.appointments?.invalid" severity="error" size="small" variant="simple">{{
                    $form.appointments.error.message }}</Message>
                <Message v-if="$form.doctor_status?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_status.error.message }}</Message>

            </div>

            <div class="flex flex-col gap-1 my-3">
                <InputText v-model="initialValues.doctor_image" name="doctor_image" type="text" placeholder="Image" />
                <Message v-if="$form.doctor_image?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_image.error.message }}</Message>
            </div>

            <Button class="btn btn-inverse-primary" fluid  type="submit" severity="secondary" label="Submit" />
        </Form>
    </div>

</template>
