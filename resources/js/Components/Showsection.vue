<template>
    <div class="card-body">
        <div class="table-responsive">


            <table class="table text-md-nowrap" id="example2">
                <thead>
                    <tr>

                        <th class="wd-15p border-bottom-0">Doctors <span class="badge badge-success">
                                {{ doctorNumInSection() }}
                            </span> </th>
                        <th class="wd-15p border-bottom-0">Patients</th>
                        <th class="wd-15p border-bottom-0">Processes</th>
                    </tr>
                </thead>
                <tbody v-for="item in uniqueItems" :key="item.id">

                    <tr v-if="item.section.id == section_id">

                        <td v-if="item.doctor.id">
                            {{ item.doctor.name }}
                        </td>

                        <td>
                            {{ item.name }}
                        </td>


                        <td>
                            <a class="mr-2 modal-effect btn btn-sm btn-warning" id="boobs" data-effect="effect-scale"
                                data-toggle="modal" onclick="onClickFunc(event)" href="#edit{{ $doctor->id }}">edit<i
                                    class="las la-pen"></i></a>
                            <a class="modal-effect btn btn-sm btn-danger" data-effect="effect-scale" data-toggle="modal"
                                href="#delete{{ $doctor->id }}">delete<i class="las la-trash"></i></a>

                        </td>

                    </tr>
                </tbody>




            </table>
        </div>
    </div>
</template>

<script>
import axios from "axios";
import { string } from "zod";

export default {
    props: {
        data: {
            type: string, // declaring datatype recieved from the blade
            required: true
        }
    },
    data() {
        return {
            selectAll: false,
            items: [],
            patients: [],
            section_id: '',

        };
    },
    computed: {
        uniqueItems() {
            // return [...new Set(this.patients)];
            return this.patients.filter((value, index, self) => {
                return index === self.findIndex((t) => t.id === value.id);
            });
        }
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
        this.getDoctor();
        this.getPatients();
        this.section_id = this.data; //to get section_id from index.blade
        this.doctorNumInSection(); // to get number of doctors in this section

    },
    methods: {



        doctorNumInSection() {
            return this.items.filter(item => item.section.id == this.section_id).length;
        },

        getDoctor() {
            axios
                .get("http://127.0.0.1:8000/api/doctors")
                .then((response) => {
                    this.items = response.data.map((doctor) => ({
                        ...doctor,
                        selected: false, // Initialize selected property
                    }));
                    this.error = null; // Reset error on successful fetch
                })
                .catch((error) => {
                    this.error =
                        "Failed to load sections. Please try again later."; // Set error message
                });
        },
        getPatients() {
            axios
                .get("http://127.0.0.1:8000/api/patients")
                .then((response) => {
                    this.patients = response.data.map((patient) => ({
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
