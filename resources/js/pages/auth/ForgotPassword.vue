<script setup>
import { useGenerateImageVariant } from "@core/composable/useGenerateImageVariant";
import { VNodeRenderer } from "@layouts/components/VNodeRenderer";
import { themeConfig } from "@themeConfig";
import authV2ForgotPasswordIllustrationDark from "@images/pages/auth-v2-forgot-password-illustration-dark.png";
import authV2ForgotPasswordIllustrationLight from "@images/pages/auth-v2-forgot-password-illustration-light.png";
import authV2MaskDark from "@images/pages/misc-mask-dark.png";
import authV2MaskLight from "@images/pages/misc-mask-light.png";
import { useForm, Link } from "@inertiajs/vue3";
import AppTextField from "@core/components/app-form-elements/AppTextField.vue";

const authThemeImg = useGenerateImageVariant(
  authV2ForgotPasswordIllustrationLight,
  authV2ForgotPasswordIllustrationDark
);
const authThemeMask = useGenerateImageVariant(authV2MaskLight, authV2MaskDark);

definePage({
  meta: {
    layout: "blank",
    unauthenticatedOnly: true,
  },
});

const form = useForm({
  email: null,
});
</script>

<template>
  <div class="auth-wrapper d-flex align-center justify-center pa-4">
    <div class="position-relative my-sm-16">
      <VCardText class="d-sm-none text-center mb-6 pb-0">
        <h2 class="text-h4 font-weight-bold text-white">WELCOME ABOARD!</h2>
      </VCardText>
      <VCard
        class="auth-card pa-4"
        max-width="700"
        :class="$vuetify.display.smAndUp ? 'pa-6' : 'pa-0'"
      >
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
          <h3 class="text-h3 mb-1 text-center">Forgot Password?</h3>
          <p class="mb-0 text-center">
            Enter your email and we'll send you instructions to reset your
            password
          </p>
        </VCardText>

        <VCardText>
          <p
            v-if="$page.props.flash.status"
            class="font-weight-bold text-white mt-4 mb-5"
          >
            {{ $page.props.flash.status }}
          </p>

          <VForm
            v-else
            @submit.prevent="form.post('/forgot-password')"
            class="mb-3"
          >
            <VRow>
              <!-- email -->
              <VCol cols="12">
                <AppTextField
                  label="Email"
                  v-model="form.email"
                  :error-messages="form.errors.email"
                  :rules="[requiredValidator]"
                  type="email"
                  placeholder="Enter your email"
                  autofocus
                />
              </VCol>

              <!-- Reset link -->
              <VCol cols="12">
                <VBtn block type="submit" :disabled="form.processing">
                  Submit
                </VBtn>
              </VCol>

              <!-- back to login -->
              <VCol cols="12">
                <Link class="d-flex align-center justify-center" href="/login">
                  <span>Back to login</span>
                </Link>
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
