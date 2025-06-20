<template>
  <Head title="Users" />
  <Layout>
    <section>
      <!-- 👉 Widgets -->

      <VCard class="mb-6">
        <VCardText class="border-bottom pt-24 pb-1 mb-5">
          <h4 class="text-header">User Account</h4>
        </VCardText>
        <VCardText class="d-flex flex-wrap gap-4 border-bottom">
          <div class="me-3 d-flex gap-3">
            <AppSelect
              :model-value="itemsPerPage"
              :items="[
                { value: 10, title: '10' },
                { value: 25, title: '25' },
                { value: 50, title: '50' },
                { value: 100, title: '100' },
                { value: -1, title: 'All' },
              ]"
              style="inline-size: 6.25rem"
              @update:model-value="itemsPerPage = parseInt($event, 10)"
            />
          </div>
          <VSpacer />

          <div
            class="app-user-search-filter d-flex align-center flex-wrap gap-4"
          >
            <!-- 👉 Search  -->
            <div style="inline-size: 15.625rem">
              <AppTextField v-model="search" placeholder="Search User" />
            </div>
            <!-- 👉 Add user button -->
            <VBtn
              style="background: var(--v-background-gradient)"
              prepend-icon="tabler-plus"
              @click="isAddNewUserDrawerVisible = true"
            >
              Add New User
            </VBtn>
          </div>
        </VCardText>
        <!-- SECTION datatable -->
        <VDataTableServer
          v-model:items-per-page="itemsPerPage"
          v-model:page="page"
          :items-length="userData.total"
          :items-per-page-options="[
            { value: 5, title: '5' },
            { value: 10, title: '10' },
            { value: -1, title: '$vuetify.dataFooter.itemsPerPageAll' },
          ]"
          :headers="headers"
          :items="userData.data"
          item-value="id"
          class="text-no-wrap"
          @update:options="updateOptions"
        >
          <!-- user -->
          <template #item.user="{ item }">
            <div class="d-flex align-center gap-x-4">
              <VAvatar
                size="34"
                :variant="!item.avatar ? 'tonal' : undefined"
                :color="
                  !item.avatar
                    ? resolveUserRoleVariant(item.role).color
                    : undefined
                "
              >
                <VImg v-if="item.avatar" :src="item.avatar" />
                <span v-else>{{ avatarText(item.name) }}</span>
              </VAvatar>
              <div class="d-flex flex-column">
                <h6 class="text-base">
                  <Link :href="route('users.show', { id: item.id })">
                    {{ item.name }}
                  </Link>
                </h6>
                <div class="text-sm">
                  {{ item.email }}
                </div>
              </div>
            </div>
          </template>

          <!-- Status -->
          <template #item.status="{ item }">
            <VChip
              :color="resolveUserStatusVariant(item.status)"
              size="small"
              label
              class="text-capitalize"
            >
              {{ item.status }}
            </VChip>
          </template>

          <!-- Actions -->
          <template #item.actions="{ item }">
            <!-- <IconBtn @click="detailUser(item.id)">
              <VIcon icon="tabler-eye" />
            </IconBtn>

            <IconBtn @click="editlUser(item.id)">
              <VIcon icon="tabler-pencil" />
            </IconBtn> -->

            <IconBtn @click="deleteUser(item.id)">
              <VIcon icon="tabler-trash" />
            </IconBtn>
          </template>

          <!-- pagination -->
          <template #bottom>
            <TablePagination
              v-model:page="page"
              :items-per-page="itemsPerPage"
              :total-items="userData.total"
            />
          </template>

          <!-- created at -->
          <template #item.created_at="{ item }">
            <span class="text-sm">{{ formatDate(item.created_at) }}</span>
          </template>

          <!-- role -->
          <template #item.role="{ item }">
            <div class="d-flex align-center gap-1">
              <img
                v-if="item.role?.id === 1"
                src="/images/super_admin.png"
                width="30"
                height="30"
                alt="Admin"
              />
              <img
                v-else-if="item.role?.id === 2"
                src="/images/staff.svg"
                width="16"
                height="16"
                alt="Staff"
              />
              <img
                v-else-if="item.role?.id === 3"
                src="/images/customer.svg"
                width="16"
                height="16"
                alt="Customer"
              />
              <img
                v-else-if="item.role?.id === 4"
                src="/images/user.svg"
                width="16"
                height="16"
                alt="User"
              />
              <span>{{ item.role?.name ?? "—" }}</span>
            </div>
          </template>
        </VDataTableServer>
        <!-- SECTION -->
      </VCard>
      <AddNewUserDrawer
        v-model:is-drawer-open="isAddNewUserDrawerVisible"
        @user-data="addNewUser"
        @userData="fetchData"
        :roles="roles"
      />
    </section>
  </Layout>
  <VDialog v-model="isDeleteDialogOpen" persistent width="400">
    <DialogCloseBtn @click="isDeleteDialogOpen = !isDeleteDialogOpen" />

    <VCard class="px-8 py-8">
      <VCardTitle>
        <h4 class="text-center">Delete User</h4>
      </VCardTitle>
      <div class="text-center uppercase text-base">
        user deleted can’t be restored
      </div>
      <VSpacer />
      <div class="d-flex justify-center gap-1 mt-5">
        <VBtn color="secondary" @click="isDeleteDialogOpen = false"
          >Cancel</VBtn
        >
        <VBtn
          color="error"
          @click="confirmDeleteUser"
          prepend-icon="tabler-trash"
          >Delete</VBtn
        >
      </div>
    </VCard>
  </VDialog>
</template>
<script setup>
import { Head, router, Link } from "@inertiajs/vue3";
import { debounce } from "lodash";
import Swal from "sweetalert2";
import { toast } from "vue3-toastify";
import Layout from "../../layouts/blank.vue";
import AddNewUserDrawer from "@/pages/user/AddNewUserDrawer.vue";

const users = ref([]);
const isAddNewUserDrawerVisible = ref(false);

const props = defineProps({
  userData: Object,
  filters: Object,
  roles: Object,
  qty_user: Number,
});

const headers = [
  // { title: "ID", key: "id" },
  // { title: "Name", key: "name" },
  // { title: "Email", key: "email" },
  { title: "User", key: "user", sortable: true },
  { title: "Created At", key: "created_at", sortable: true },
  { title: "Role", key: "role", sortable: true },
  { title: "Actions", key: "actions", sortable: false },
];

const search = ref(props.filters.search || "");
const page = ref(props.userData.current_page);
const itemsPerPage = ref(props.userData.per_page);

const fetchData = async () => {
  router.get(
    route("users.index"),
    {
      search: search.value,
      page: page.value,
      paginate: itemsPerPage.value,
    },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
    }
  );
};

watch(search, debounce(fetchData, 300));
watch([page, itemsPerPage], fetchData);

const widgetData = ref([
  {
    title: "Session",
    value: props.qty_user,
    desc: "Total Users",
    icon: "tabler-users",
    iconColor: "primary",
  },
]);

const updateOptions = (options) => {
  page.value = options.page;
  itemsPerPage.value = options.itemsPerPage;
};

// const deleteUser = async (id) => {
//   const result = await Swal.fire({
//     title: "Are you sure? <br> <i class='fa-solid fa-trash-can'></i>",
//     text: "This action cannot be undone! The data will be permanently deleted!",
//     icon: "warning",
//     showCancelButton: true,
//     confirmButtonColor: "#ea5455",
//     cancelButtonColor: "#6CC9CF",
//     confirmButtonText: "Yes, Proceed!",
//     cancelButtonText: "Cancel",
//   });

//   if (result.isConfirmed) {
//     router.delete(route("users.destroy", id), {
//       preserveScroll: true,
//       onSuccess: () => {
//         toast.success("user deleted successfully", {
//           theme: "colored",
//           type: "success",
//         });
//         fetchData();
//         widgetData.value[0].value = widgetData.value[0].value - 1;
//       },
//       onError: (errors) => {
//         toast.error("An error occurred while deleting the user.", {
//           theme: "colored",
//           type: "error",
//         });
//       },
//     });
//   }
// };

const detailUser = async (id) => {
  router.visit(route("users.show", id));
};

const editlUser = async (id) => {
  router.visit(route("users.edit", id));
};

const addNewUser = () => {
  fetchData();
  widgetData.value[0].value = widgetData.value[0].value + 1;
};

const resolveUserRoleVariant = (role) => {
  const name = role?.name?.toLowerCase();

  switch (name) {
    case "admin":
      return { color: "error" };
    case "editor":
      return { color: "warning" };
    case "user":
      return { color: "primary" };
    default:
      return { color: "secondary" };
  }
};

const isDeleteDialogOpen = ref(false);
const selectedUserId = ref(null);
const deleteUser = (id) => {
  selectedUserId.value = id;
  isDeleteDialogOpen.value = true;
};
const confirmDeleteUser = async () => {
  if (!selectedUserId.value) return;

  router.delete(route("users.destroy", selectedUserId.value), {
    preserveScroll: true,
    onSuccess: () => {
      toast.success("User deleted successfully", { theme: "colored" });
      fetchData();
      widgetData.value[0].value -= 1;
    },
    onError: () => {
      toast.error("An error occurred while deleting the user.", {
        theme: "colored",
      });
    },
  });

  isDeleteDialogOpen.value = false;
  selectedUserId.value = null;
};
</script>
