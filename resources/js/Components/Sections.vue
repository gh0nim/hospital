<template>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table text-md-nowrap" id="example2">
                <thead>
                    <tr>
                        <th class="wd-15p border-bottom-0">
                            <input type="checkbox" v-model="selectAll" @change="toggleSelectAll" />
                        </th>
                        <th class="wd-15p border-bottom-0">Name</th>
                        <th class="wd-15p border-bottom-0">Description</th>
                        <th class="wd-15p border-bottom-0">Process</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in items" :key="item.id">
                        <td>
                            <input type="checkbox" v-model="item.selected" />
                        </td>
                        <td>
                            <a v-on:click="showSection(id = item.id);"  >
                                {{ item.name }}
                            </a>
                        </td>
                        <td>{{ item.description }}</td>

                        <td>
                            <a class="mr-2 modal-effect btn btn-sm btn-inverse-warning" id="boobs" data-effect="effect-scale"
                                data-toggle="modal" onclick="onClickFunc(event)" href="#edit{{ $doctor->id }}">edit<i
                                    class="las la-pen"></i></a>
                            <a class="modal-effect btn btn-sm btn-inverse-danger" data-effect="effect-scale" data-toggle="modal"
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

export default {
    data() {
        return {
            selectAll: false,
            items: [],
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
    },
    methods: {
        showSection(id) {
            console.log("section id : " + id);
            window.location = `section/show/${id}`


        },
        getSection() {
            axios
                .get("http://127.0.0.1:8000/api/sections")
                .then((response) => {
                    this.items = response.data.map((section) => ({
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
