<template>
  <div>
    <h2 class="text-h5 font-weight-bold mb-4">Site Settings</h2>

    <VCard>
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
                dense
                label="Setting Value"
                hide-details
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
              @click="saveSetting(key)"
              size="small"
            >
              Save
            </VBtn>
            <VBtn v-else color="info" @click="startEditing(key)" size="small">
              Edit
            </VBtn>
          </div>
        </div>
      </VCardText>
    </VCard>
  </div>
</template>

<script setup>
import { router } from "@inertiajs/vue3";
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
