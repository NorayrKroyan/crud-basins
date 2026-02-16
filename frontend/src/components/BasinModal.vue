<template>
  <div v-if="open" class="modalOverlay" @click.self="emit('close')">
    <div class="modalCard">
      <div class="modalHeader">
        <div class="modalTitle">
          Basin Form
          <span v-if="Number(form.is_deleted) === 1" class="pillDeleted">DELETED</span>
        </div>
        <button class="iconBtn" @click="emit('close')" aria-label="Close">✕</button>
      </div>

      <div class="modalBody">
        <div class="formColWrap">
          <div class="row">
            <div class="lbl">Basin Name:</div>
            <div class="ctl">
              <input class="input inputMed" v-model.trim="form.basin_name" type="text" />
            </div>
          </div>

          <div class="row">
            <div class="lbl">State:</div>
            <div class="ctl">
              <input class="input" v-model.trim="form.basin_state" maxlength="2" style="max-width:120px;" />
            </div>
          </div>
        </div>

        <div v-if="error" class="err" style="margin-top:12px;">
          {{ error }}
        </div>
      </div>

      <div class="modalFooter">
        <div class="actions">
          <button v-if="!isNew && Number(form.is_deleted) === 0" class="btnDanger" :disabled="saving" @click="onDelete">
            Delete
          </button>
          <button v-if="!isNew && Number(form.is_deleted) === 1" class="btn" :disabled="saving" @click="onRestore">
            Restore
          </button>
        </div>

        <div class="actions">
          <button class="btnPrimary" :disabled="saving || !canSave" @click="onSave">
            {{ saving ? 'Saving…' : 'Save and return' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue'
import { createBasin, updateBasin, softDeleteBasin, restoreBasin } from '../api/basins.js'

const props = defineProps({
  open: { type: Boolean, default: false },
  row: { type: Object, default: null },
})

const emit = defineEmits(['close', 'saved'])

const saving = ref(false)
const error = ref('')

const form = reactive({
  basin_id: null,
  basin_name: '',
  basin_state: '',
  is_deleted: 0,
})

const isNew = computed(() => !form.basin_id)
const canSave = computed(() => String(form.basin_name || '').trim().length > 0)

watch(
    () => props.open,
    (v) => {
      if (!v) return
      error.value = ''
      const r = props.row

      if (!r) {
        Object.assign(form, { basin_id: null, basin_name: '', basin_state: '', is_deleted: 0 })
        return
      }

      Object.assign(form, {
        basin_id: r.basin_id ?? null,
        basin_name: r.basin_name ?? '',
        basin_state: r.basin_state ?? '',
        is_deleted: Number(r.is_deleted ?? 0),
      })
    },
    { immediate: true }
)

function payload() {
  return {
    basin_name: String(form.basin_name || '').trim() || null,
    basin_state: String(form.basin_state || '').trim().toUpperCase() || null,
  }
}

async function onSave() {
  saving.value = true
  error.value = ''
  try {
    const res = isNew.value
        ? await createBasin(payload())
        : await updateBasin(form.basin_id, payload())

    emit('saved', res)
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}

async function onDelete() {
  saving.value = true
  error.value = ''
  try {
    await softDeleteBasin(form.basin_id)
    emit('saved')
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}

async function onRestore() {
  saving.value = true
  error.value = ''
  try {
    await restoreBasin(form.basin_id)
    emit('saved')
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}
</script>

<style scoped>
.formColWrap { display:flex; flex-direction:column; gap:12px; }
.row { display:grid; grid-template-columns:180px 1fr; align-items:center; gap:12px; }
.lbl { text-align:right; font-weight:900; font-size:13px; color:#111827; white-space:nowrap; }
.ctl { width:100%; }
.inputMed { max-width:360px; }
</style>
