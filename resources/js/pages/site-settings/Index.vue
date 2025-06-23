<template>
  <Head title="Site Settings" />
  <Layout>
    <section>
      <VCard class="mb-6">
        <VCardText class="border-bottom pt-24 pb-1 mb-5">
          <h4 class="text-header">Site Settings</h4>
        </VCardText>

        <VCardText>
          <div
            v-for="(value, key) in editableSettings"
            :key="key"
            class="d-flex align-center justify-space-between mb-4"
          >
            <div class="flex-grow-1">
              <div v-if="editingKey === key">
                <VTextField
                  v-model="editableSettings[key]"
                  label="Setting Value"
                  hide-details
                  dense
                />
              </div>
              <div v-else class="text-body-1">
                {{ value }}
              </div>
            </div>

            <div class="ml-4">
              <VBtn
                v-if="editingKey === key"
                color="primary"
                size="small"
                @click="saveSetting(key)"
              >
                Save
              </VBtn>
              <VBtn v-else color="info" size="small" @click="startEditing(key)">
                Edit
              </VBtn>
            </div>
          </div>

          <div v-if="!Object.keys(editableSettings).length" class="text-body-1">
            No settings available.
          </div>
        </VCardText>
      </VCard>
    </section>
  </Layout>
</template>

<script setup>
import Layout from "@/layouts/blank.vue";
import { Head, router } from "@inertiajs/vue3";
import { ref } from "vue";
import { toast } from "vue3-toastify";

const props = defineProps({
  settings: Object,
});

const editableSettings = ref({ ...props.settings });
const editingKey = ref(null);

const startEditing = (key) => {
  editingKey.value = key;
};

const saveSetting = (key) => {
  router.post(
    route("site-settings.update"),
    { [key]: editableSettings.value[key] },
    {
      preserveScroll: true,
      onSuccess: () => {
        toast.success("Updated successfully");
        editingKey.value = null;
      },
      onError: () => {
        toast.error("Failed to update setting");
      },
    }
  );
};
</script>
