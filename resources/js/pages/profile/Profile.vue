<template>
  <Head title="Profile" />
  <Layout>
    <VRow class="mt-5">
      <!-- Left: Profile Card -->
      <VCol cols="12" md="4">
        <VCard>
          <VCardText class="text-center">
            <div
              class="d-flex align-center justify-between gap-2 p-24"
              style="background: #d8f9ff; border-radius: 0.75rem"
            >
              <div>
                <VAvatar
                  size="100"
                  class="mb-4"
                  :image="
                    user.profile_photo_path || '/images/avatar-placeholder.png'
                  "
                />
                <div class="text-h6 text-left mt-auto font-weight-bold">
                  AccelCard QR code
                </div>
                <div class="text-caption text-left mb-2">Scan Me ></div>
              </div>
              <div class="qr-image">
                <img
                  :src="`/qr/${user.id}`"
                  alt="QR Code"
                  width="200"
                  height="200"
                />
              </div>
            </div>
          </VCardText>

          <VDivider />
          <VCard>
            <div class="box-info">
              <VCardText>
                <VList density="compact">
                  <VListItem>
                    <template #prepend><VIcon icon="tabler-user" /></template>
                    <VListItemTitle>Name</VListItemTitle>
                    <VListItemSubtitle>{{ user.name }}</VListItemSubtitle>
                  </VListItem>

                  <VListItem>
                    <template #prepend
                      ><VIcon icon="tabler-briefcase"
                    /></template>
                    <VListItemTitle>Position</VListItemTitle>
                    <VListItemSubtitle>{{ user.position }}</VListItemSubtitle>
                  </VListItem>

                  <VListItem>
                    <template #prepend
                      ><VIcon icon="tabler-building"
                    /></template>
                    <VListItemTitle>Affiliation</VListItemTitle>
                    <VListItemSubtitle>{{ user.company }}</VListItemSubtitle>
                  </VListItem>

                  <VListItem>
                    <template #prepend
                      ><VIcon icon="tabler-map-pin"
                    /></template>
                    <VListItemTitle>Location</VListItemTitle>
                    <VListItemSubtitle>{{ user.address }}</VListItemSubtitle>
                  </VListItem>

                  <VListItem>
                    <template #prepend><VIcon icon="tabler-phone" /></template>
                    <VListItemTitle>Contact</VListItemTitle>
                    <VListItemSubtitle>
                      {{ user.phone }}<br />{{ user.email }}
                    </VListItemSubtitle>
                  </VListItem>
                </VList>
              </VCardText>

              <VCardActions class="justify-center">
                <VBtn
                  class="w-100"
                  style="
                    background: var(--v-background-gradient);
                    color: #fff !important;
                  "
                  @click="isEditDialogOpen = true"
                >
                  Edit
                </VBtn>
              </VCardActions>
            </div>
          </VCard>
        </VCard>
      </VCol>

      <!-- Right: Empty or future content -->
      <VCol cols="12" md="8">
        <div
          class="h-100 rounded bg-grey-lighten-4"
          style="min-height: 300px"
        />
      </VCol>
    </VRow>
    <VDialog
      v-model="isEditDialogOpen"
      persistent
      max-width="760"
      class="popup-edit-profile"
    >
      <VCard style="padding: 2.5rem 5rem">
        <VCardTitle class="text-h5 font-weight-bold">
          Edit User Information
        </VCardTitle>
        <VCardSubtitle>Updating user details</VCardSubtitle>

        <VCardText>
          <VForm @submit.prevent="submitProfileEdit" ref="formRef">
            <VRow>
              <VCol cols="12" md="12">
                <AppTextField
                  type="file"
                  label="Profile Photo"
                  @change="(e) => (form.profile_photo_path = e.target.files[0])"
                  prepend-inner-icon="tabler-photo"
                />
              </VCol>

              <VCol cols="12" md="6">
                <AppTextField
                  v-model="form.first_name"
                  label="First Name"
                  placeholder="John"
                />
              </VCol>
              <VCol cols="12" md="6">
                <AppTextField
                  v-model="form.last_name"
                  label="First Name"
                  placeholder="John"
                />
              </VCol>
              <VCol cols="12" md="6">
                <AppTextField
                  v-model="form.position"
                  label="Position"
                  placeholder="Enter your position"
                />
              </VCol>
              <VCol cols="12" md="6">
                <AppTextField
                  v-model="form.company"
                  label="Affiliation"
                  placeholder="Enter your company"
                />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <AppTextField
                  v-model="form.website"
                  label="Company Website"
                  placeholder="Enter your company website"
                />
              </VCol>
              <VCol cols="12">
                <AppTextField
                  v-model="form.address"
                  label="Address"
                  placeholder="Enter your address"
                />
              </VCol>
              <VCol cols="12">
                <AppTextField
                  v-model="form.phone"
                  label="Phone Number"
                  placeholder="Enter your phone number"
                />
              </VCol>
              <VCol cols="12">
                <AppTextField
                  v-model="form.email"
                  label="Email"
                  placeholder="Enter your Email"
                />
              </VCol>
              <VCol cols="6">
                <VBtn
                  class="me-3 w-100"
                  style="background: var(--v-background-gradient)"
                  @click="submitProfileEdit"
                  >Update</VBtn
                >
              </VCol>
              <VCol cols="6">
                <VBtn
                  class="w-100"
                  variant="tonal"
                  color="secondary"
                  @click="isEditDialogOpen = false"
                  >Cancel</VBtn
                >
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </VDialog>
  </Layout>
</template>

<script setup>
import Layout from "@/layouts/blank.vue";
import { Head, router } from "@inertiajs/vue3";
import { reactive, ref } from "vue";

const props = defineProps({
  user: Object,
});
const qrImage = `/qr/${props.user.id}`;

// const settings = async () => {
//   router.visit(route("user.profile-edit"));
// };
// QR dynamically generated from user ID or email
// const qrImage = `https://api.qrserver.com/v1/create-qr-code/?data=User:${props.user.id},${props.user.email}&size=130x130`;

const isEditDialogOpen = ref(false);
const photoInput = ref(null);
const formRef = ref(null);

const form = reactive({
  profile_photo_path: null,
  first_name: props.user.first_name || "",
  last_name: props.user.last_name || "",
  position: props.user.position || "",
  company: props.user.company || "",
  website: props.user.website || "",
  address: props.user.address || "",
  phone: props.user.phone || "",
  email: props.user.email || "",
});

const previewPhotoUrl = ref(props.user.profile_photo_path || null);

const handleFileUpload = (e) => {
  const file = e.target.files[0];
  if (file) {
    form.profile_photo_path = file;
    previewPhotoUrl.value = URL.createObjectURL(file);
  }
};

const submitProfileEdit = () => {
  const formData = new FormData();

  for (const key in form) {
    if (form[key] !== null) {
      formData.append(key, form[key]);
    }
  }

  for (let [key, value] of formData.entries()) {
    console.log(`${key}: ${value}`);
  }

  router.post(route("user.profile.update", props.user.id), formData, {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      isEditDialogOpen.value = false;
    },
    onError: (errors) => {
      console.error("Validation errors:", errors);
    },
  });
};
</script>
