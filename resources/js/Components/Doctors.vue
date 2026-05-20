<template>

    <!-- {{ outPut }} -->
    <!-- {{ selectedIds }} -->
    <div v-if="error" class="alert alert-danger">
        {{ error }}
    <div class="card-body d-flex justify-content-end">
        <button type="button" v-on:click="delete_checked()" class="btn btn-inverse-danger">delete all checked</button>

    </div>
    <div class="card-body">
        <div class="table-responsive">
            <Toast />
            <table class="table text-md-nowrap" id="example2">
                <thead>
                    <tr>
                        <th class="wd-15p border-bottom-0">
                            <input v-if="items.length != 0" type="checkbox" v-model="selectAll"
                                @change="toggleSelectAll" />
                        </th>
                        <th class="wd-15p border-bottom-0">Name
                        </th>
                        <th class="wd-15p border-bottom-0">Email
                        </th>
                        <th class="wd-15p border-bottom-0">Phone
                        </th>
                        <th class="wd-15p border-bottom-0">Section
                        </th>
                        <th class="wd-15p border-bottom-0">Status
                        </th>
                        <th class="wd-15p border-bottom-0">Appointments
                        </th>
                        <th class="wd-15p border-bottom-0">Photo
                        </th>
                        <th class="wd-15p border-bottom-0">Processes</th>

                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(item, index) in items" :key="index">


                        <td>
                            <input type="checkbox" v-model="item.selected" />
                        </td>
                        <td>{{ item.name }}</td>
                        <td>{{ item.email }}</td>
                        <td>{{ item.phone }}</td>
                        <td> {{ item.section.name }} </td>
                        <td> {{ item.status == 1 ? "enabled" : "disabled" }}</td>
                        <!-- <td> {{ item.appointments[0].name }}</td> -->
                        <td>
                            <img v-if="item.image == null" src="/images/Doctors_images/pic-1.png">
                            <img v-else :src="`/images/Doctors_images/${item.image.file_name}`">
                        </td>
                        <td>
                            <a class="mr-2 modal-effect btn btn-sm btn-inverse-warning" id="boobs"
                                data-effect="effect-scale" data-toggle="modal"
                                v-on:click="editDoctor(id = item.id)">edit<i class="las la-pen"></i></a>
                            <button class="modal-effect btn btn-sm btn-inverse-danger" data-effect="effect-scale"
                                data-toggle="modal" v-on:click="deleteOneDoctor(id = item.id)">delete<i
                                    class="las la-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>



</template>

<script>


import axios from 'axios';
import Toast from 'primevue/toast';
export default {
    components: {
        Toast
    },
    data() {
        return {
            outPut: '',
            selectedIds: '',
            selectAll: false,
            items: [],         //doctors
            selectedItems: []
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

        this.getDoctor();

    },
    methods: {
        deleteOneDoctor(id) {
            this.$toast.add({ severity: 'info', summary: 'attention', detail: 'doctor deleted successfully', life: 5000 });
            axios.post('http://127.0.0.1:8000/api/doctors/delete/', { id, msg: 'deleted successfully' })
                .then(response => {
                    this.getDoctor();
                    this.outPut = response.data
                })


        },
      async  getDoctor() {
           await axios.get('http://127.0.0.1:8000/api/doctors')
                .then(response => {
                    this.items = response.data
                    this.error = null; // Reset error on successful fetch
                })
                .catch(error => {

                    this.error = 'Failed to load doctors. Please try again later.'; // Set error message
                });
        },


        toggleSelectAll() {
            this.items.forEach(item => {
                item.selected = this.selectAll;
            });
        },
        updateSelectAll() {
            this.selectAll = this.items.every(item => item.selected);
        },
        delete_checked() {

            // selected indices
            const selectedIndices = this.items
                .map((item, index) => item.selected ? index : null) // Map selected items to their indices
                .filter(index => index !== null); // Filter out null values (non-selected items)

            // selected ids
            const selectedIds = this.items
                .map((item, index) => item.selected ? item.id : null) // Map selected items to their indices
                .filter(index => index !== null);

            if (selectedIndices == '') {
                this.$toast.add({ severity: 'error', summary: 'attention', detail: 'please select at least one item', life: 5000 });

            } else {

                axios.post('http://127.0.0.1:8000/api/doctors/delete/checked', { ids: selectedIds })
                    .then(response => {
                        this.$toast.add({ severity: 'info', summary: 'attention', detail: 'Selected doctors deleted successfully', life: 5000 });
                        this.getDoctor();
                        // this.selectedIds = response.data
                    })
            }

            console.log("Selected indices:", selectedIndices);
            console.log("Selected ids:", selectedIds);


        },
        editDoctor(id) {
            window.location = `http://127.0.0.1:8000/en/test/update_doctor/${id}`
            // axios.get(`http://127.0.0.1:8000/en/test/update_doctor/${id}`)
        }
    }
};

</script>
