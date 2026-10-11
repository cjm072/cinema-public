<template>
  <div>

    <!-- HEADER -->
    <div class="page-header">

      <h1>Movies</h1>

      <button
        class="create-btn"
        @click="openCreateModal"
      >
        + Add Movie
      </button>

    </div>

    <!-- TABLE -->
    <div class="movie-table">

      <div class="table-head table-row">
        <span>Poster</span>
        <span>Title</span>
        <span>Duration</span>
        <span>Genre</span>
        <span>Actions</span>
      </div>

      <div
        class="table-row"
        v-for="movie in movies"
        :key="movie.id"
      >

        <img
          :src="movie.poster_url"
          class="poster"
        >

        <span>{{ movie.title }}</span>
        <span>{{ movie.duration }} mins</span>
        <span>{{ movie.genre }}</span>

        <div class="actions">

          <button
            class="edit-btn"
            @click="openEditModal(movie)"
          >
            Edit
          </button>

          <button
            class="delete-btn"
            @click="openDeleteModal(movie)"
          >
            Delete
          </button>

        </div>

      </div>

    </div>

    <!-- CREATE / EDIT MODAL -->
    <div
      v-if="showMovieModal"
      class="modal-overlay"
      @click.self="closeMovieModal"
    >

      <div class="modal">

        <div class="modal-header">
          <h2>
            {{ isEditMode ? 'Edit Movie' : 'Add Movie' }}
          </h2>

          <button
            class="close-btn"
            @click="closeMovieModal"
          >
            ✕
          </button>
        </div>

        <div class="modal-body">

          <!-- TITLE -->
          <div class="form-group">
            <label>Title</label>

            <input
              v-model="movieForm.title"
              type="text"
            >
          </div>

          <!-- DIRECTOR -->
          <div class="form-group">
            <label>Director</label>

            <input
              v-model="movieForm.director"
              type="text"
            >
          </div>

          <!-- CAST -->
          <div class="form-group">
            <label>Cast</label>

            <div
              class="array-input"
              v-for="(cast, index) in movieForm.cast"
              :key="index"
            >

              <input
                v-model="movieForm.cast[index]"
                type="text"
              >

              <button
                class="remove-btn"
                @click="removeCast(index)"
              >
                Remove
              </button>

            </div>

            <button
              class="secondary-btn"
              @click="addCast"
            >
              + Add Cast
            </button>
          </div>

          <!-- DESCRIPTION -->
          <div class="form-group">
            <label>Description</label>

            <textarea
              v-model="movieForm.description"
              rows="4"
            ></textarea>
          </div>

          <!-- DURATION -->
          <div class="form-group">
            <label>Duration (minutes)</label>

            <input
              v-model="movieForm.duration"
              type="number"
            >
          </div>

          <!-- GENRE -->
          <div class="form-group">
            <label>Genre</label>

            <input
              v-model="movieForm.genre"
              type="text"
            >
          </div>

          <!-- LANGUAGE -->
          <div class="form-group">
            <label>Language</label>

            <input
              v-model="movieForm.language"
              type="text"
            >
          </div>

          <!-- SUBTITLES -->
          <div class="form-group">
            <label>Subtitles</label>

            <div
              class="array-input"
              v-for="(subtitle, index) in movieForm.subtitles"
              :key="index"
            >

              <input
                v-model="movieForm.subtitles[index]"
                type="text"
              >

              <button
                class="remove-btn"
                @click="removeSubtitle(index)"
              >
                Remove
              </button>

            </div>

            <button
              class="secondary-btn"
              @click="addSubtitle"
            >
              + Add Subtitle
            </button>
          </div>

          <!-- POSTER -->
          <div class="form-group">

            <label>Poster</label>

            <input
              type="file"
              accept="image/*"
              @change="handlePosterUpload"
            >

            <img
              v-if="posterPreview"
              :src="posterPreview"
              class="preview-image"
            >

          </div>

          <!-- BANNER -->
          <div class="form-group">

            <label>Banner</label>

            <input
              type="file"
              accept="image/*"
              @change="handleBannerUpload"
            >

            <img
              v-if="bannerPreview"
              :src="bannerPreview"
              class="banner-preview"
            >

          </div>

        </div>

        <div class="modal-footer">

          <button
            class="cancel-btn"
            @click="closeMovieModal"
          >
            Cancel
          </button>

          <button
            class="save-btn"
            @click="saveMovie"
          >
            {{ isEditMode ? 'Update Movie' : 'Create Movie' }}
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

        <h2>Delete Movie</h2>

        <p>
          Are you sure you want to delete
          <strong>{{ selectedMovie?.title }}</strong>?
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
            @click="deleteMovie"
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

import { getMovies, createMovie, updateMovie, deleteMovie as deleteMovieApi } from '@/api/admin/movie'

const movies = ref([])

const showMovieModal = ref(false)

const showDeleteModal = ref(false)

const isEditMode = ref(false)

const selectedMovie = ref(null)

const posterPreview = ref('')

const bannerPreview = ref('')

const movieForm = ref({
  title: '',
  director: '',
  cast: [''],
  description: '',
  duration: '',
  genre: '',
  language: '',
  subtitles: [''],
  poster: null,
  banner: null,
})

async function fetchMovies() {
  try {
    const response = await getMovies()

    movies.value = response.data

  } catch (error) {
    console.error(error.response?.data || error.message)
  }
}

function resetForm() {

  movieForm.value = {
    title: '',
    director: '',
    cast: [''],
    description: '',
    duration: '',
    genre: '',
    language: '',
    subtitles: [''],
    poster: null,
    banner: null,
  }

  posterPreview.value = ''

  bannerPreview.value = ''
}

function openCreateModal() {

  isEditMode.value = false

  resetForm()

  showMovieModal.value = true
}

function openEditModal(movie) {

  isEditMode.value = true

  selectedMovie.value = movie

  movieForm.value = {
    title: movie.title || '',
    director: movie.director || '',
    cast: movie.cast || [''],
    description: movie.description || '',
    duration: movie.duration || '',
    genre: movie.genre || '',
    language: movie.language || '',
    subtitles: movie.subtitles || [''],
    poster: null,
    banner: null,
  }

  posterPreview.value = movie.poster_url || ''

  bannerPreview.value = movie.banner_url || ''

  showMovieModal.value = true
}

function closeMovieModal() {
  showMovieModal.value = false
}

async function saveMovie() {

  try {

    const formData = new FormData()

    formData.append('title', movieForm.value.title)

    formData.append('director', movieForm.value.director)

    formData.append('description', movieForm.value.description)

    formData.append('duration', movieForm.value.duration)

    formData.append('genre', movieForm.value.genre)

    formData.append('language', movieForm.value.language)

    movieForm.value.cast.forEach((cast, index) => {
      formData.append(`cast[${index}]`, cast)
    })

    movieForm.value.subtitles.forEach((subtitle, index) => {
      formData.append(`subtitles[${index}]`, subtitle)
    })

    if (movieForm.value.poster) {
      formData.append('poster', movieForm.value.poster)
    }

    if (movieForm.value.banner) {
      formData.append('banner', movieForm.value.banner)
    }

    if (isEditMode.value) {

      formData.append('_method', 'PUT')

      await updateMovie(selectedMovie.value.id, formData)

    } else {

      await createMovie(formData)
    }

    await fetchMovies()

    closeMovieModal()

  } catch (error) {
    console.error(error.response?.data || error.message)
  }
}

function openDeleteModal(movie) {

  selectedMovie.value = movie

  showDeleteModal.value = true
}

function closeDeleteModal() {
  showDeleteModal.value = false
}

async function deleteMovie() {

  try {

    await deleteMovieApi(selectedMovie.value.id)

    await fetchMovies()

    closeDeleteModal()

  } catch (error) {
    console.error(error.response?.data || error.message)
  }
}

function addCast() {
  movieForm.value.cast.push('')
}

function removeCast(index) {
  movieForm.value.cast.splice(index, 1)
}

function addSubtitle() {
  movieForm.value.subtitles.push('')
}

function removeSubtitle(index) {
  movieForm.value.subtitles.splice(index, 1)
}

function handlePosterUpload(event) {

  const file = event.target.files[0]

  if (!file) return

  movieForm.value.poster = file

  posterPreview.value = URL.createObjectURL(file)
}

function handleBannerUpload(event) {

  const file = event.target.files[0]

  if (!file) return

  movieForm.value.banner = file

  bannerPreview.value = URL.createObjectURL(file)
}

onMounted(() => {
  fetchMovies()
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
  border: none;
  padding: 12px 18px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  color: #000;
}

.movie-table {
  background: #111;
  border-radius: 12px;
  overflow-x: auto;
}

.table-row {
  display: grid;
  grid-template-columns: 100px 1fr 140px 140px 180px;
  align-items: center;
  padding: 18px;
  border-bottom: 1px solid #222;
  min-width: 760px;
}

.table-head {
  background: #1a1a1a;
  font-weight: 600;
}

.poster {
  width: 70px;
  border-radius: 8px;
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

/* MODAL */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.7);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal {
  width: 700px;
  max-height: 90vh;
  overflow-y: auto;
  background: #111;
  border-radius: 14px;
  padding: 25px;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

.close-btn {
  background: transparent;
  border: none;
  color: white;
  font-size: 22px;
  cursor: pointer;
}

.modal-body {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.form-group label {
  font-weight: 600;
}

.form-group input,
.form-group textarea {
  background: #1a1a1a;
  border: 1px solid #333;
  color: white;
  padding: 12px;
  border-radius: 8px;
}

.array-input {
  display: flex;
  gap: 10px;
}

.remove-btn {
  background: #ff4d4f;
  border: none;
  color: white;
  padding: 10px;
  border-radius: 6px;
  cursor: pointer;
}

.secondary-btn {
  width: fit-content;
  background: #222;
  border: none;
  color: white;
  padding: 10px 14px;
  border-radius: 6px;
  cursor: pointer;
}

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 14px;
  margin-top: 25px;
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
  border: none;
  padding: 12px 18px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  color: #000;
}

/* DELETE */
.delete-modal {
  width: 400px;
  background: #111;
  border-radius: 14px;
  padding: 30px;
}

.delete-actions {
  display: flex;
  justify-content: flex-end;
  gap: 14px;
  margin-top: 20px;
}

.delete-confirm-btn {
  background: #ff4d4f;
  color: white;
  border: none;
  padding: 12px 18px;
  border-radius: 8px;
  cursor: pointer;
}

.preview-image {
  width: 120px;
  border-radius: 10px;
  margin-top: 10px;
}

.banner-preview {
  width: 100%;
  max-height: 180px;
  object-fit: cover;
  border-radius: 10px;
  margin-top: 10px;
}

/* =========================
   TABLET
========================= */
@media (max-width: 1024px) {

  .page-header {
    gap: 15px;
  }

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
  }

  .create-btn {
    width: 100%;
  }

  .modal {
    width: calc(100% - 30px);
    max-height: 95vh;
    padding: 20px;
  }

  .delete-modal {
    width: calc(100% - 30px);
  }

  .array-input {
    flex-direction: column;
  }

  .remove-btn {
    width: 100%;
  }

  .modal-footer {
    flex-direction: column-reverse;
  }

  .modal-footer button {
    width: 100%;
  }

}
</style>