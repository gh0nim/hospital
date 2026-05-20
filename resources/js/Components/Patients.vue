<template>
    <div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table text-md-nowrap" id="example2">
                    <thead>
                        <tr>

                            <th class="wd-15p border-bottom-0">#</th>
                            <th class="wd-15p border-bottom-0">Patient Name
                            </th>

                            <th class="wd-15p border-bottom-0">Phone
                            </th>
                            <th class="wd-15p border-bottom-0">Patient Section
                            </th>
                            <th class="wd-15p border-bottom-0">Patient Gender</th>
                            <th class="wd-15p border-bottom-0">Doctor responsable </th>
                            <th class="wd-15p border-bottom-0">Age</th>
                            <th class="wd-15p border-bottom-0">Time of entry</th>
                            <th class="wd-15p border-bottom-0">Date of entry</th>
                            <th class="wd-15p border-bottom-0">Date of birth</th>
                            <th class="wd-15p border-bottom-0">Date of exit</th>
                            <th class="wd-15p border-bottom-0">Processes</th>

                        </tr>
                    </thead>
                    <tbody>

                        <tr v-for="(item, index) in items" :key="index">
                            <!-- {{ item }} -->
                            <td> {{ index + 1 }} </td>
                            <td>{{ item.name }} </td>
                            <td>{{ item.phone }} </td>
                            <td>{{ item.section.name }} </td>
                            <td>{{ item.Gender == 1 ? 'male':'female' }} </td>
                            <td>{{ item.doctor.name }} </td>
                            <td>{{ parseInt(Date().slice(11, 15)) - parseInt(item.Date_of_Birth) }} </td>

                            <td>{{ item.created_at.slice(11, 16) }} </td>
                            <td>{{ item.created_at.slice(0, 10) }} </td>
                            <td>{{ item.Date_of_Birth }} </td>
                            <td><input type="date" readonly></td>

                            <td>
                                <a class="modal-effect btn btn-inverse-warning mr-2" data-effect="effect-scale"
                                    data-toggle="modal" href="#edit{{ $patient->id }}">edit<i
                                        class="las la-pen"></i></a>
                                <a class="modal-effect btn btn-inverse-danger" data-effect="effect-scale"
                                    data-toggle="modal" href="#delete{{ $patient->id }}">delete<i
                                        class="las la-trash"></i></a>
                            </td>


                        </tr>


                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";


export default {
    data() {
        return {
            selectAll: false,
            items: [],
            doctors: [],
            sections: [],
        };
    },
    watch: {
        items: {
            handler() {
                this.updateSelectAll();
            },
            deep: true,
        },
    },
    mounted() {
        this.getSection();
        this.getDoctor();
        this.getPatient();
    },
    methods: {
        showSection(id) {
            console.log("section id : " + id);
            window.location = `section/show/${id}`


        },
        getPatient() {
            axios
                .get("http://127.0.0.1:8000/api/patients")
                .then((response) => {
                    this.items = response.data.map((patient) => ({
                        ...patient,
                        selected: false, // Initialize selected property
                    }));
                    this.error = null; // Reset error on successful fetch
                })
                .catch((error) => {
                    this.error =
                        "Failed to load sections. Please try again later."; // Set error message
                });
        },
        getDoctor() {
            axios.get('http://127.0.0.1:8000/api/doctors')
                .then(response => {
                    this.doctors = response.data
                    this.error = null; // Reset error on successful fetch
                })
                .catch(error => {

                    this.error = 'Failed to load doctors. Please try again later.'; // Set error message
                });
        },
        getSection() {
            axios
                .get("http://127.0.0.1:8000/api/sections")
                .then((response) => {
                    this.sections = response.data.map((section) => ({
                        ...section,
                        selected: false, // Initialize selected property
                    }));
                    this.error = null; // Reset error on successful fetch
                })
                .catch((error) => {
                    this.error =
                        "Failed to load sections. Please try again later."; // Set error message
                });
        },
        toggleSelectAll() {
            this.items.forEach((item) => {
                item.selected = this.selectAll;
            });
        },
        updateSelectAll() {
            this.selectAll = this.items.every((item) => item.selected);
        },
    },
};
</script>
