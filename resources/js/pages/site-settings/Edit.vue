<template>
  <VForm @submit.prevent="submit">
    <AppTextField
      v-model="form.login_welcome_text"
      label="Login Welcome Text"
    />

    <VBtn type="submit" color="primary">Save</VBtn>
  </VForm>
</template>

<script setup>
import { useForm } from "@inertiajs/vue3";

const props = defineProps({
  loginWelcomeText: String,
});

const form = useForm({
  login_welcome_text: props.loginWelcomeText,
});

const submit = () => {
  form.post(route("site-settings.update"));
};
</script>
