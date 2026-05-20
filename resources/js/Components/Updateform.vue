<script>
import InputText from 'primevue/inputtext';
import Message from 'primevue/message';
import Select from 'primevue/select';
import MultiSelect from 'primevue/multiselect';


import { Form } from '@primevue/forms';

import axios from 'axios';
import Toast from 'primevue/toast';



export default {
    props: {
        data: {
            type: Object, // or Array, depending on your data
            required: true
        }
    }
    ,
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
            dataFromTheBlade: [],
            //data that was passed from controller as ($doctor) to the blade contains updateform component

            selectedDays: null,
            items: [], //contains sections

            selectedSection: '',
            status: [
                { name: 'enabled', code: 1 },
                { name: 'disabled', code: 0 },
            ],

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
        this.dataFromTheBlade = this.data;
        // this.selectedSection = this.dataFromTheBlade.section.name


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

        onFormSubmitUpdate({ valid }) {
            if (valid) {
                this.$toast.add({ severity: 'success', summary: 'Form is submitted.', detail: 'doctor updated successfully', life: 5000 });

                // Submit form data to the Laravel route via POST request
                // await axios.post('http://127.0.0.1:8000/api/doctors/edit', this.dataFromTheBlade)
                //     .then(response => {
                //         this.OutputData = response.data; //form data show
                //         // window.location = 'http://127.0.0.1:8000/en/doctors';
                //     });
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
    <div>
        ********************************
    </div>
    {{ dataFromTheBlade }}
    <!--
    <div>
        --------------------------------------------
    </div>
    <div v-for="(item, index) in items" :key="index">
        <div v-if="item.id == dataFromTheBlade.section_id">
            {{ item.name }}</div>
    </div> -->


    <div class="card flex justify-center mr-5" style="padding-right:130px ;">

        <Form v-slot="$form" :dataFromTheBlade :resolver :validateOnValueUpdate="false" :validateOnBlur="true"
            @submit="onFormSubmitUpdate" class="flex flex-col gap-4 w-full sm:w-56">
            <Toast />

            <div class="flex flex-col gap-1 d-flex justify-content-between">
                <InputText :value="dataFromTheBlade.name"  name="doctor_name" type="text"
                    placeholder="Name" />
                <InputText :value="dataFromTheBlade.phone" name="doctor_phone" type="number" placeholder="Phone" />
            </div>
            <div class="flex flex-col gap-1 d-flex justify-content-between">
                <Message v-if="$form.doctor_name?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_name.error.message }}</Message>
                <Message v-if="$form.doctor_phone?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_phone.error.message }}</Message>
            </div>

            <div class="flex flex-col gap-1 d-flex justify-content-between mt-3">

                <InputText :value="dataFromTheBlade.email" name="doctor_email" type="text" placeholder="Mail" />
                <InputText :value="dataFromTheBlade.password" name="doctor_password" type="hidden"
                    placeholder="Password" />
            </div>
            <div class="flex flex-col gap-1 d-flex justify-content-between">
                <Message v-if="$form.doctor_email?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_email.error.message }}</Message>

                <!-- <Message v-if="$form.doctor_password?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_password.error.message }}</Message> -->

            </div>



            <div class="flex flex-col gap-1 d-flex justify-content-between mt-3">




                <Select :value="dataFromTheBlade.section" style="width: 240px;" name="doctor_section" :options="items"
                    optionLabel="name" placeholder="Select a Section" />





                <MultiSelect :value="dataFromTheBlade.appointments" :options="days" optionLabel="name" filter
                    name="appointments[]" placeholder="Select your days" :maxSelectedLabels="3" class="w-full md:w-100"
                    style="width: 250px;" />
                <Select :value="dataFromTheBlade.status" :options="status" option-label="name" name="doctor_status"
                    placeholder="Status" />
            </div>
            <div class="flex flex-col gap-1 d-flex justify-content-between">

                <Message v-if="$form.doctor_section?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_section.error.message }}</Message>
                <Message v-if="$form.appointments?.invalid" severity="error" size="small" variant="simple">{{
                    $form.appointments.error.message }}</Message>
                <Message v-if="$form.doctor_status?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_status.error.message }}</Message>

            </div>

            <div class="flex flex-col gap-1 my-3">
                <InputText :value="dataFromTheBlade.doctor_image" name="doctor_image" type="text"
                    placeholder="Image" />
                <Message v-if="$form.doctor_image?.invalid" severity="error" size="small" variant="simple">{{
                    $form.doctor_image.error.message }}</Message>
            </div>

            <Button class="btn btn-inverse-primary" type="submit" severity="secondary" label="update" fluid />
        </Form>
    </div>

</template>
