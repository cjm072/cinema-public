<template>
  <div>

    <!-- HEADER -->
    <div class="page-header">

      <h1>Showtimes</h1>

      <button
        class="create-btn"
        @click="openCreateModal"
      >
        + Add Showtime
      </button>

    </div>

    <!-- TABLE -->
    <div class="showtime-table">

      <div class="table-head table-row">
        <span>Movie</span>
        <span>Hall</span>
        <span>Start Time</span>
        <span>End Time</span>
        <span>Price</span>
        <span>Actions</span>
      </div>

      <div
        v-for="showtime in showtimes"
        :key="showtime.id"
        class="table-row"
      >

        <span>{{ showtime.movie?.title }}</span>

        <span>
          {{ showtime.hall?.name }}
        </span>

        <span>
          {{ formatDate(showtime.start_time) }}
        </span>

        <span>
          {{ formatDate(showtime.end_time) }}
        </span>

        <span>
          RM {{ showtime.price }}
        </span>

        <div class="actions">

          <button
            class="edit-btn"
            @click="openEditModal(showtime)"
          >
            Edit
          </button>

          <button
            class="delete-btn"
            @click="openDeleteModal(showtime)"
          >
            Delete
          </button>

        </div>

      </div>

    </div>

    <!-- CREATE / EDIT MODAL -->
    <div
      v-if="showShowtimeModal"
      class="modal-overlay"
      @click.self="closeShowtimeModal"
    >

      <div class="modal">

        <div class="modal-header">

          <h2>
            {{ isEditMode ? 'Edit Showtime' : 'Add Showtime' }}
          </h2>

          <button
            class="close-btn"
            @click="closeShowtimeModal"
          >
            ✕
          </button>

        </div>

        <div class="modal-body">

          <!-- MOVIE -->
          <div class="form-group">

            <label>Movie</label>

            <select v-model="showtimeForm.movie_id">

              <option value="">
                Select Movie
              </option>

              <option
                v-for="movie in movies"
                :key="movie.id"
                :value="movie.id"
              >
                {{ movie.title }}
              </option>

            </select>

          </div>

          <!-- HALL -->
          <div class="form-group">

            <label>Hall</label>

            <select v-model="showtimeForm.hall_id">

              <option value="">
                Select Hall
              </option>

              <option
                v-for="hall in halls"
                :key="hall.id"
                :value="hall.id"
              >
                {{ hall.name }}
              </option>

            </select>

          </div>

          <!-- START TIME -->
          <div class="form-group">

            <label>Start Time</label>

            <input
              type="datetime-local"
              v-model="showtimeForm.start_time"
            >

          </div>

          <!-- END TIME -->
          <div class="form-group">

            <label>End Time</label>

            <input
              type="datetime-local"
              v-model="showtimeForm.end_time"
            >

          </div>

          <!-- PRICE -->
          <div class="form-group">

            <label>Price (RM)</label>

            <input
              type="number"
              min="0"
              step="0.01"
              v-model="showtimeForm.price"
            >

          </div>

        </div>

        <div class="modal-footer">

          <button
            class="cancel-btn"
            @click="closeShowtimeModal"
          >
            Cancel
          </button>

          <button
            class="save-btn"
            @click="saveShowtime"
          >
            {{ isEditMode ? 'Update Showtime' : 'Create Showtime' }}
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

        <h2>Delete Showtime</h2>

        <p>
          Are you sure you want to delete this showtime?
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
            @click="deleteShowtime"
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
import { getShowtimesByCinema, createShowtime , updateShowtime, deleteShowtime as deleteShowtimeApi} from '@/api/admin/showtime'
import { getMovies } from '@/api/admin/movie'
import { getHallsByCinema } from '@/api/admin/hall'
import { useAdminStore } from '@/stores/admin'

const adminStore = useAdminStore()

const showtimes = ref([])

const movies = ref([])

const halls = ref([])

const showShowtimeModal = ref(false)

const showDeleteModal = ref(false)

const isEditMode = ref(false)

const selectedShowtime = ref(null)

const showtimeForm = ref({
  movie_id: '',
  hall_id: '',
  start_time: '',
  end_time: '',
  price: ''
})

function resetForm() {

  showtimeForm.value = {
    movie_id: '',
    hall_id: '',
    start_time: '',
    end_time: '',
    price: ''
  }
}

function openCreateModal() {

  isEditMode.value = false

  resetForm()

  showShowtimeModal.value = true
}

function openEditModal(showtime) {

  isEditMode.value = true

  selectedShowtime.value = showtime

  showtimeForm.value = {
    movie_id: showtime.movie_id,
    hall_id: showtime.hall_id,
    start_time: showtime.start_time?.slice(0, 16),
    end_time: showtime.end_time?.slice(0, 16),
    price: showtime.price
  }

  showShowtimeModal.value = true
}

function closeShowtimeModal() {
  showShowtimeModal.value = false
}

async function saveShowtime() {

  try {

    const formData = new FormData()

    formData.append('movie_id', showtimeForm.value.movie_id)

    formData.append('hall_id', showtimeForm.value.hall_id)

    formData.append('start_time', showtimeForm.value.start_time)

    formData.append('end_time', showtimeForm.value.end_time)

    formData.append('price', showtimeForm.value.price)

    if (isEditMode.value) {

      formData.append('_method', 'PUT')

      await updateShowtime(selectedShowtime.value.id, formData)

    } else {

      await createShowtime(formData)
    }

    closeShowtimeModal()

    fetchShowtime()

  } catch (error) {
    console.error(error)
  }
}

function openDeleteModal(showtime) {

  selectedShowtime.value = showtime

  showDeleteModal.value = true
}

function closeDeleteModal() {
  showDeleteModal.value = false
}

async function deleteShowtime() {

  try {

    await deleteShowtimeApi(selectedShowtime.value.id)

    closeDeleteModal()

    fetchShowtime()

  } catch (error) {
    console.error(error)
  }
}

function formatDate(dateString) {

  if (!dateString) return '-'

  return new Date(dateString)
    .toLocaleString()
}

async function fetchShowtime() {
  try {
    const response = await getShowtimesByCinema(adminStore.selectedCinema.id)

    showtimes.value = response.data

  } catch (error) {
    console.error(error.response?.data || error.message)
  }
}

async function fetchMovie() {
  try {
    const response = await getMovies()

    movies.value = response.data

  } catch (error) {
    console.error(error.response?.data || error.message)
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
  fetchShowtime()
  fetchMovie()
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
  grid-template-columns: 1.4fr 1fr 1.5fr 1.5fr 120px 180px;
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