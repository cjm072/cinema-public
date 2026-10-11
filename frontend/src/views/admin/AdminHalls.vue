<template>
  <div>

    <!-- HEADER -->
    <div class="page-header">

      <h1>Halls</h1>

      <button
        class="create-btn"
        @click="openCreateModal"
      >
        + Add Hall
      </button>

    </div>

    <!-- TABLE -->
    <div class="showtime-table">

      <div class="table-head table-row">
        <span>Name</span>
        <span>Total Seats</span>
        <span>Actions</span>
      </div>

      <div
        v-for="hall in halls"
        :key="hall.id"
        class="table-row"
      >

        <span>{{ hall.name }}</span>

        <span>
          {{ hall.total_seats }}
        </span>

        <div class="actions">

          <button
            class="edit-btn"
            @click="openEditModal(hall)"
          >
            Edit
          </button>

          <button
            class="delete-btn"
            @click="openDeleteModal(hall)"
          >
            Delete
          </button>

        </div>

      </div>

    </div>

    <!-- CREATE / EDIT MODAL -->
    <div
      v-if="showHallModal"
      class="modal-overlay"
      @click.self="closeHallModal"
    >

      <div class="modal">

        <div class="modal-header">

          <h2>
            {{ isEditMode ? 'Edit Hall' : 'Add Hall' }}
          </h2>

          <button
            class="close-btn"
            @click="closeHallModal"
          >
            ✕
          </button>

        </div>

        <div class="modal-body">

          <!-- NAME -->
          <div class="form-group">
            <label>Name</label>

            <input
              v-model="hallForm.name"
              type="text"
            >
          </div>

          <!-- TOTAL SEATS -->
          <div class="form-group">
            <label>Total Seats</label>

            <input
              v-model="hallForm.total_seats"
              type="number"
            >
          </div>

        </div>

        <div class="modal-footer">

          <button
            class="cancel-btn"
            @click="closeHallModal"
          >
            Cancel
          </button>

          <button
            class="save-btn"
            @click="saveHall"
          >
            {{ isEditMode ? 'Update Hall' : 'Create Hall' }}
          </button>

        </div>

      </div>

    </div>

    <!-- DELETE MODAL -->
    <div
      v-if="showDeleteModal"
      class="modal-overlay"
      @click.self="closeDeleteModal"
    >

      <div class="delete-modal">

        <h2>Delete Hall</h2>

        <p>
          Are you sure you want to delete this hall?
        </p>

        <div class="delete-actions">

          <button
            class="cancel-btn"
            @click="closeDeleteModal"
          >
            Cancel
          </button>

          <button
            class="delete-confirm-btn"
            @click="deleteHall"
          >
            Delete
          </button>

        </div>

      </div>

    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getHallsByCinema, createHall , updateHall, deleteHall as deleteHallApi } from '@/api/admin/hall'
import { useAdminStore } from '@/stores/admin'

const adminStore = useAdminStore()

const showtimes = ref([])

const movies = ref([])

const halls = ref([])

const showHallModal = ref(false)

const showDeleteModal = ref(false)

const isEditMode = ref(false)

const selectedHall = ref(null)

const hallForm = ref({
  name: '',
  total_seats: ''
})

function resetForm() {

  hallForm.value = {
    name: '',
    total_seats: ''
  }
}

function openCreateModal() {

  isEditMode.value = false

  resetForm()

  showHallModal.value = true
}

function openEditModal(hall) {

  isEditMode.value = true

  selectedHall.value = hall

  hallForm.value = {
    name: hall.name,
    total_seats: hall.total_seats
  }

  showHallModal.value = true
}

function closeHallModal() {
  showHallModal.value = false
}

async function saveHall() {

  try {

    const formData = new FormData()

    formData.append('name', hallForm.value.name)

    formData.append('total_seats', hallForm.value.total_seats)

    formData.append('cinema_id', adminStore.selectedCinema.id)
    
    if (isEditMode.value) {

      formData.append('_method', 'PUT')

      await updateHall(selectedHall.value.id, formData)

    } else {

      await createHall(formData)
    }

    closeHallModal()

    fetchHall()

  } catch (error) {
    console.error(error)
  }
}

function openDeleteModal(hall) {

  selectedHall.value = hall

  showDeleteModal.value = true
}

function closeDeleteModal() {
  showDeleteModal.value = false
}

async function deleteHall() {

  try {

    await deleteHallApi(selectedHall.value.id)

    closeDeleteModal()

    fetchHall()

  } catch (error) {
    console.error(error)
  }
}

async function fetchHall() {
  try {
    const response = await getHallsByCinema(adminStore.selectedCinema.id)

    halls.value = response.data

  } catch (error) {
    console.error(error.response?.data || error.message)
  }
}

onMounted(() => {
  fetchHall()
})
</script>

<style scoped lang="scss">
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.create-btn {
  background: #ffef00;
  color: #000;
  border: none;
  padding: 12px 18px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
}

.showtime-table {
  background: #111;
  border-radius: 12px;
  overflow-x: auto;
}

.table-row {
  display: grid;
  grid-template-columns: 1.4fr 1fr 120px 180px;
  align-items: center;
  padding: 18px;
  border-bottom: 1px solid #222;
  min-width: 760px;
}

.table-head {
  background: #1a1a1a;
  font-weight: 600;
}

.actions {
  display: flex;
  gap: 10px;
}

.actions button {
  border: none;
  padding: 8px 14px;
  border-radius: 6px;
  cursor: pointer;
}

.edit-btn {
  background: #ffef00;
  color: #000;
}

.delete-btn {
  background: #ff4d4f;
  color: white;
}

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,.7);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal {
  width: 650px;
  background: #111;
  border-radius: 14px;
  padding: 25px;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 25px;
}

.close-btn {
  background: transparent;
  border: none;
  color: white;
  cursor: pointer;
  font-size: 22px;
}

.modal-body {
  display: flex;
  flex-direction: column;
  gap: 18px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-group input,
.form-group select {
  background: #1a1a1a;
  border: 1px solid #333;
  color: white;
  padding: 12px;
  border-radius: 8px;
}

.modal-footer {
  margin-top: 25px;
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

.cancel-btn {
  background: #222;
  color: white;
  border: none;
  padding: 12px 18px;
  border-radius: 8px;
  cursor: pointer;
}

.save-btn {
  background: #ffef00;
  color: #000;
  border: none;
  padding: 12px 18px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
}

.delete-modal {
  width: 400px;
  background: #111;
  border-radius: 14px;
  padding: 30px;
}

.delete-actions {
  margin-top: 20px;
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

.delete-confirm-btn {
  background: #ff4d4f;
  color: white;
  border: none;
  padding: 12px 18px;
  border-radius: 8px;
  cursor: pointer;
}

/* =========================
   TABLET
========================= */
@media (max-width: 1024px) {

  .modal {
    width: 90%;
  }

}


/* =========================
   MOBILE
========================= */
@media (max-width: 768px) {

  .page-header {
    flex-direction: column;
    align-items: stretch;
    gap: 15px;
  }

  .create-btn {
    width: 100%;
  }

  .modal {
    width: calc(100% - 30px);
    padding: 20px;
  }

  .delete-modal {
    width: calc(100% - 30px);
  }

  .modal-footer {
    flex-direction: column-reverse;
  }

  .modal-footer button {
    width: 100%;
  }

}
</style>