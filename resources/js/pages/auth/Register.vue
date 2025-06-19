<script setup>
import { VForm } from "vuetify/components/VForm";
import AuthProvider from "@/views/pages/authentication/AuthProvider.vue";
import { VNodeRenderer } from "@layouts/components/VNodeRenderer";
import { themeConfig } from "@themeConfig";
import authV2RegisterIllustrationBorderedDark from "@images/pages/auth-v2-register-illustration-bordered-dark.png";
import authV2RegisterIllustrationBorderedLight from "@images/pages/auth-v2-register-illustration-bordered-light.png";
import authV2RegisterIllustrationDark from "@images/pages/auth-v2-register-illustration-dark.png";
import authV2RegisterIllustrationLight from "@images/pages/auth-v2-register-illustration-light.png";
import authV2MaskDark from "@images/pages/misc-mask-dark.png";
import authV2MaskLight from "@images/pages/misc-mask-light.png";
import { useForm, Link } from "@inertiajs/vue3";
import AppTextField from "@core/components/app-form-elements/AppTextField.vue";

const imageVariant = useGenerateImageVariant(
  authV2RegisterIllustrationLight,
  authV2RegisterIllustrationDark,
  authV2RegisterIllustrationBorderedLight,
  authV2RegisterIllustrationBorderedDark,
  true
);
const authThemeMask = useGenerateImageVariant(authV2MaskLight, authV2MaskDark);

definePage({
  meta: {
    layout: "blank",
    unauthenticatedOnly: true,
  },
});

const form = useForm({
  // username: "",
  email: "",
  // name: "",
  first_name: "",
  last_name: "",
  company: "",
  position: "",
  // country: "",
  password: "",
  password_confirmation: "",
  privacyPolicies: false,
});

const isPasswordVisible = ref(false);
</script>

<template>
  <div class="auth-wrapper d-flex align-center justify-center pa-4">
    <div class="position-relative my-sm-16">
      <VCardText class="d-sm-none text-center pb-0 mb-6">
        <h2 class="text-h4 font-weight-bold text-white">WELCOME ABOARD!</h2>
      </VCardText>
      <VCard flat :max-width="700" class="mt-sm-0 pa-4 auth-card">
        <VCardItem class="justify-center d-none d-sm-flex">
          <VCardTitle>
            <RouterLink to="/">
              <div class="app-logo d-flex flex-column gap-4">
                <VImg
                  width="auto"
                  src="images/accelerate_logo.png"
                  class="mx-auto logo-form"
                />
              </div>
            </RouterLink>
          </VCardTitle>
        </VCardItem>
        <VCardText>
          <h3 class="text-h3 mb-1 text-center">Create Your Account Now!</h3>
          <p class="mb-0 text-center">Enter Your Account Details</p>
        </VCardText>

        <VCardText>
          <VForm @submit.prevent="form.post('/register')">
            <VRow>
              <VCol cols="6">
                <AppTextField
                  v-model="form.first_name"
                  :error-messages="form.errors.first_name"
                  :rules="[requiredValidator]"
                  label="First Name"
                  type="text"
                  placeholder="First Name"
                />
              </VCol>

              <VCol cols="6">
                <AppTextField
                  v-model="form.last_name"
                  :error-messages="form.errors.last_name"
                  :rules="[requiredValidator]"
                  label="Last Name"
                  type="text"
                  placeholder="Last Name"
                />
              </VCol>

              <!-- company -->
              <VCol cols="6">
                <AppTextField
                  v-model="form.company"
                  :error-messages="form.errors.company"
                  :rules="[requiredValidator]"
                  label="Company"
                  type="text"
                  placeholder="Enter your company name"
                />
              </VCol>

              <!-- Position -->
              <VCol cols="6">
                <AppTextField
                  v-model="form.position"
                  :error-messages="form.errors.position"
                  :rules="[requiredValidator]"
                  label="Position"
                  type="text"
                  placeholder="Enter your job title"
                />
              </VCol>

              <!-- email -->
              <VCol cols="12">
                <AppTextField
                  v-model="form.email"
                  :error-messages="form.errors.email"
                  :rules="[requiredValidator, emailValidator]"
                  label="Email"
                  type="email"
                  placeholder="johndoe@email.com"
                />
              </VCol>

              <!-- phone -->
              <VCol cols="12">
                <AppTextField
                  v-model="form.phone"
                  :error-messages="form.errors.phone"
                  :rules="[requiredValidator]"
                  label="Phone"
                  type="tel"
                  placeholder="Enter your phone number"
                />
              </VCol>
              <!-- email -->
              <!-- <VCol cols="12">
                <AppTextField
                  v-model="form.name"
                  :error-messages="form.errors.name"
                  :rules="[requiredValidator]"
                  label="Name"
                  type="text"
                  placeholder="John Doe"
                />
              </VCol> -->

              <!-- password -->
              <VCol cols="12">
                <AppTextField
                  v-model="form.password"
                  :error-messages="form.errors.password"
                  :rules="[requiredValidator]"
                  label="Password"
                  placeholder="············"
                  :type="isPasswordVisible ? 'text' : 'password'"
                  :append-inner-icon="
                    isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'
                  "
                  @click:append-inner="isPasswordVisible = !isPasswordVisible"
                />
              </VCol>

              <!-- password -->
              <VCol cols="12">
                <AppTextField
                  v-model="form.password_confirmation"
                  :error-messages="form.errors.password_confirmation"
                  :rules="[requiredValidator]"
                  label="Confirm password"
                  placeholder="············"
                  :type="isPasswordVisible ? 'text' : 'password'"
                  :append-inner-icon="
                    isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'
                  "
                  @click:append-inner="isPasswordVisible = !isPasswordVisible"
                />
              </VCol>

              <div class="d-flex align-center mt-2 mb-4">
                <VCheckbox
                  id="privacy-policy"
                  v-model="form.privacyPolicies"
                  :error-messages="form.errors.privacyPolicies"
                  inline
                />
                <VLabel for="privacy-policy" style="opacity: 1">
                  <span class="me-1">I agree to</span>
                  <a href="javascript:void(0)" class="text-primary"
                    >privacy policy & terms</a
                  >
                </VLabel>
              </div>

              <VBtn block type="submit"> Create An Account </VBtn>

              <!-- create account -->
              <VCol cols="12" class="text-center text-base">
                <span>Already have an account?</span>
                <Link class="text-primary ms-2" href="/login"> Login </Link>
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </div>
  </div>
</template>

<style lang="scss">
@use "@core-scss/template/pages/page-auth.scss";
</style>
