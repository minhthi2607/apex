<script setup>
import { ref, h, onMounted } from "vue";
import { useGenerateImageVariant } from "@core/composable/useGenerateImageVariant";
import authV2LoginIllustrationBorderedDark from "@images/pages/auth-v2-login-illustration-bordered-dark.png";
import authV2LoginIllustrationBorderedLight from "@images/pages/auth-v2-login-illustration-bordered-light.png";
import authV2LoginIllustrationDark from "@images/pages/auth-v2-login-illustration-dark.png";
import authV2LoginIllustrationLight from "@images/pages/auth-v2-login-illustration-light.png";
import authV2MaskDark from "@images/pages/misc-mask-dark.png";
import authV2MaskLight from "@images/pages/misc-mask-light.png";
import { VNodeRenderer } from "@layouts/components/VNodeRenderer";
import { themeConfig } from "@themeConfig";
import AppTextField from "@core/components/app-form-elements/AppTextField.vue";
import { useForm, Head, Link } from "@inertiajs/vue3";
import authV1BottomShape from "@images/svg/auth-v1-bottom-shape.svg?raw";
import authV1TopShape from "@images/svg/auth-v1-top-shape.svg?raw";

definePage({
  meta: {
    layout: "blank",
    public: true,
  },
});

const isLoading = ref(true);
onMounted(() => {
  setTimeout(() => {
    isLoading.value = false;
  }, 1500);
});

const form = useForm({
  login: null,
  password: null,
  remember: false,
});

const isPasswordVisible = ref(false);
const authThemeImg = useGenerateImageVariant(
  authV2LoginIllustrationLight,
  authV2LoginIllustrationDark,
  authV2LoginIllustrationBorderedLight,
  authV2LoginIllustrationBorderedDark,
  true
);
const authThemeMask = useGenerateImageVariant(authV2MaskLight, authV2MaskDark);
</script>

<template>
  <Head title="Login" />

  <div
    v-if="isLoading"
    class="auth-wrapper loading-screen d-flex flex-column align-center justify-center"
  >
    <img src="/images/apex_logo_white.png" alt="Logo" class="mb-6 mb-logo" />

    <img src="/images/loading.gif" alt="Loading..." />

    <p class="mt-4 text-white font-weight-medium text-body-1">
      An Event Management & Security Platform by APEX
    </p>
  </div>

  <div v-else class="auth-wrapper d-flex align-center justify-center pa-4">
    <div class="position-relative my-sm-16">
      <VCardText class="d-sm-none text-center pb-0 mb-6">
        <h2 class="text-h4 font-weight-bold text-white">WELCOME ABOARD!</h2>
      </VCardText>
      <VCard
        class="auth-card pa-4"
        max-width="700"
        :class="$vuetify.display.smAndUp ? 'pa-6' : 'pa-0'"
      >
        <VCardItem class="justify-center">
          <VCardTitle>
            <RouterLink to="/">
              <div class="app-logo d-flex flex-column gap-4">
                <VImg
                  width="auto"
                  src="images/accelerate_logo.png"
                  class="mx-auto logo-form d-none d-sm-flex"
                />
              </div>
            </RouterLink>
          </VCardTitle>
        </VCardItem>
        <VCardText>
          <h3 class="text-h3 mb-1 text-center">Welcome to APEX GROUP</h3>
          <p class="mb-0 text-center">
            Please sign in to your account and start the adventure
          </p>
        </VCardText>
        <VCardText>
          <VForm @submit.prevent="form.post(route('login'))">
            <VRow>
              <VCol cols="12">
                <AppTextField
                  label="Email or Username"
                  v-model="form.login"
                  :error-messages="form.errors.login"
                  placeholder="johndoe@email.com"
                  autofocus
                />
              </VCol>
              <VCol cols="12">
                <div class="d-flex justify-space-between align-center mb-1">
                  <label for="password" class="text-body-1 font-weight-medium"
                    >Password</label
                  >
                  <Link
                    class="text-primary text-sm"
                    :href="route('password.request')"
                  >
                    Forgot Password?
                  </Link>
                </div>

                <AppTextField
                  id="password"
                  v-model="form.password"
                  :error-messages="form.errors.password"
                  :type="isPasswordVisible ? 'text' : 'password'"
                  placeholder="············"
                  autocomplete="password"
                  :append-inner-icon="
                    isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'
                  "
                  @click:append-inner="isPasswordVisible = !isPasswordVisible"
                />
                <div
                  class="d-flex align-center justify-space-between flex-wrap my-6"
                >
                  <VCheckbox v-model="form.remember" label="Remember me" />
                  <!-- <Link class="text-primary" :href="route('password.request')">
                    Forgot Password?
                  </Link> -->
                </div>
                <VBtn color="info" block type="submit">Login</VBtn>
              </VCol>
              <VCol cols="12" class="text-body-1 text-center">
                <span class="d-inline-block">Don't have account?</span>
                <Link
                  class="text-primary ms-1 d-inline-block text-body-1"
                  :href="route('register')"
                >
                  Create an account
                </Link>
              </VCol>
              <VCol cols="12" class="d-flex align-center">
                <div class="go-box">GO!</div>
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </div>
  </div>
</template>

<style lang="scss">
@use "@core-scss/template/pages/page-auth";
</style>
