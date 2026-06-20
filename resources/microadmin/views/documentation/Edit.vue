<template>
  <v-container>
    <v-row justify="center">
      <v-col cols="12" md="8">
        <v-card>
          <v-card-title class="d-flex justify-space-between align-center">
            <div>
              <v-icon left>mdi-file-document-edit</v-icon>
              Edit Documentation
            </div>
            <v-btn
              :to="{ name: 'admin_documentation_index' }"
              color="secondary"
              small
            >
              <v-icon left>mdi-arrow-left</v-icon>
              Back to List
            </v-btn>
          </v-card-title>

          <v-divider></v-divider>

          <v-card-text>
            <v-progress-linear
              indeterminate
              color="cyan"
              v-if="loading"
            ></v-progress-linear>

            <form
              v-else
              @submit.prevent="updateDocumentation"
              enctype="multipart/form-data"
            >
              <v-text-field
                label="Title *"
                v-model="form.title"
                :error-messages="form.errors.get('title')"
                outlined
                dense
                class="mb-4"
              ></v-text-field>

              <div class="mb-4">
                <label class="v-label theme--light">Description *</label>
                <ckeditor
                  :editor="Editor"
                  v-model="form.description"
                  :config="editorConfig"
                />
                <has-error :form="form" field="description" />
              </div>

              <!-- Upload New Documents -->
              <div class="mb-4">
                <label>Upload New Documents</label>
                <v-file-input
                  multiple
                  show-size
                  accept=".pdf,.doc,.docx,.xls,.xlsx"
                  label="Choose Files"
                  @change="onDocsPicked"
                  prepend-icon="mdi-file-document"
                  outlined
                  dense
                ></v-file-input>

                <div class="mt-2">
                  <div
                    v-for="(file, i) in form.newDocs"
                    :key="'new-doc-' + i"
                    class="mb-1"
                  >
                    <v-icon small left>mdi-file</v-icon>
                    {{ file.name }}
                  </div>
                </div>
              </div>

              <div v-if="form.existingDocs.length" class="mb-4">
                <label>Existing Documents</label>
                <div>
                  <div
                    v-for="(doc, i) in form.existingDocs"
                    :key="'old-doc-' + i"
                    class="mb-1 d-flex align-center"
                  >
                    <v-icon small left>mdi-file-document</v-icon>
                    <a
                      :href="base_url + doc.file"
                      target="_blank"
                      class="mr-2"
                      >{{ doc.file.split("/").pop() }}</a
                    >
                    <v-btn
                      icon
                      small
                      color="red"
                      class="delete-btn"
                      @click="deleteDocument(doc.id, i)"
                      style="margin-left: auto"
                    >
                      <v-icon small>mdi-close</v-icon>
                    </v-btn>
                  </div>
                </div>
              </div>

              <!-- Multiple Image Upload -->
              <div class="mb-4">
                <label>Upload New Images</label>
                <v-file-input
                  multiple
                  show-size
                  accept="image/png, image/jpeg, image/jpg"
                  label="Choose Images"
                  @change="onFilesPicked"
                  prepend-icon="mdi-image"
                  outlined
                  dense
                ></v-file-input>

                <div class="d-flex flex-wrap mt-2">
                  <v-img
                    v-for="(img, i) in form.newPreviews"
                    :key="'new-img-' + i"
                    :src="img"
                    class="mr-2 mb-2"
                    max-width="120"
                    max-height="100"
                    contain
                  />
                </div>
              </div>

              <!-- Existing Images -->
              <!-- Existing Images -->
              <div v-if="form.existingImages.length" class="mb-4">
                <label>Existing Images</label>
                <div class="d-flex flex-wrap">
                  <div
                    v-for="(img, i) in form.existingImages"
                    :key="'old-img-' + i"
                    class="mr-2 mb-2 position-relative"
                  >
                    <v-img
                      :src="base_url + img.image"
                      max-width="120"
                      max-height="100"
                      contain
                      class="rounded"
                    />
                    <v-btn
                      icon
                      small
                      color="red"
                      class="delete-btn"
                      @click="deleteImage(img.id, i)"
                      style="
                        position: absolute;
                        top: -10px;
                        right: -10px;
                        z-index: 2;
                      "
                    >
                      <v-icon small>mdi-close</v-icon>
                    </v-btn>
                  </div>
                </div>
              </div>

              <v-btn
                color="primary"
                type="submit"
                :loading="form.busy"
                :disabled="form.busy"
                class="mt-4"
              >
                <v-icon left>mdi-content-save</v-icon>
                Update Documentation
              </v-btn>
            </form>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script>
import Vue from "vue";
import Form from "vform";
import { HasError } from "vform/src/components/bootstrap5";
Vue.component(HasError.name, HasError);

import ClassicEditor from "@ckeditor/ckeditor5-build-classic";

export default {
  data() {
    return {
      Editor: ClassicEditor,
      form: new Form({
        id: "",
        title: "",
        description: "",
        existingImages: [],
        newImages: [],
        newPreviews: [],
        existingDocs: [],
        newDocs: [],
      }),
      editorConfig: {
        toolbar: [
          "heading",
          "|",
          "bold",
          "italic",
          "link",
          "bulletedList",
          "numberedList",
          "blockQuote",
        ],
      },
      base_url: this.$store.state.image_base_link,
      loading: true,
    };
  },

  methods: {
    fetchDocumentation() {
      this.loading = true;
      axios
        .get("/api/admin/documentation/" + this.$route.params.id)
        .then((resp) => {
          console.log("Fetched documentation data:", resp);
          if (resp.data.status === true) {
            const doc = resp.data.data;

            this.form.id = doc.id;
            this.form.title = doc.title;
            this.form.description = doc.description;

            // Extract the image field from the nested images array
            this.form.existingImages =
              doc.images.map((img) => ({ id: img.id, image: img.image })) || [];

            this.form.existingDocs =
              doc.files.map((f) => ({ id: f.id, file: f.name })) || [];
          }
        })
        .catch(() => {
          this.$toasted.error("Failed to load documentation", {
            position: "top-center",
            duration: 4000,
          });
        })
        .finally(() => {
          this.loading = false;
        });
    },

    onFilesPicked(files) {
      this.form.newImages = [];
      this.form.newPreviews = [];

      for (const file of files) {
        this.form.newImages.push(file);
        const reader = new FileReader();
        reader.onload = (e) => {
          this.form.newPreviews.push(e.target.result);
        };
        reader.readAsDataURL(file);
      }
    },

    onDocsPicked(files) {
      this.form.newDocs = Array.from(files);
    },

    updateDocumentation() {
      let formData = new FormData();
      formData.append("title", this.form.title);
      formData.append("description", this.form.description);

      this.form.newImages.forEach((file, index) => {
        formData.append(`images[${index}]`, file);
      });

      this.form.newDocs.forEach((file, index) => {
        formData.append(`documents[${index}]`, file);
      });

      this.form.busy = true;
      axios
        .post(`/api/admin/documentation/${this.form.id}`, formData, {
          headers: { "Content-Type": "multipart/form-data" },
        })
        .then((resp) => {
          if (resp.data.status === true) {
            this.$toasted.success(resp.data.message, {
              position: "top-center",
              duration: 4000,
            });
            this.$router.push({ name: "admin_documentation_index" });
          }
        })
        .catch((error) => {
          this.$toasted.error("Failed to update documentation", {
            position: "top-center",
            duration: 4000,
          });
        })
        .finally(() => {
          this.form.busy = false;
        });
    },

    deleteImage(imageId, index) {
      if (!confirm("Are you sure you want to delete this image?")) return;

      axios
        .get(`/api/admin/documentation/single-image-delete/${imageId}`)
        .then((resp) => {
          console.log(resp);
          if (resp.data.status) {
            this.form.existingImages.splice(index, 1);
            this.$toasted.success("Image deleted successfully", {
              position: "top-center",
              duration: 3000,
            });
          } else {
            this.$toasted.error(resp.data.message || "Deletion failed", {
              position: "top-center",
            });
          }
        })
        .catch((error) => {
          console.error("Error deleting image:", error);
          this.$toasted.error("Error deleting image", {
            position: "top-center",
          });
        });
    },

    deleteDocument(fileId, index) {
      if (!confirm("Are you sure you want to delete this document?")) return;

      axios
        .get(`/api/admin/documentation/single-document-delete/${fileId}`)
        .then((resp) => {
            console.log(resp);
          if (resp.data.status) {
            this.form.existingDocs.splice(index, 1);
            this.$toasted.success("Document deleted successfully", {
              position: "top-center",
              duration: 3000,
            });
          } else {
            this.$toasted.error(
              resp.data.message || "Failed to delete document",
              {
                position: "top-center",
              }
            );
          }
        })
        .catch((error) => {
          console.error("Error deleting document:", error);
          this.$toasted.error("Error deleting document", {
            position: "top-center",
          });
        });
    },
  },
  created() {
    this.fetchDocumentation();
  },
};
</script>

<style scoped>
.v-label {
  font-size: 0.875rem;
  margin-bottom: 4px;
  display: block;
}

.delete-btn {
  background-color: rgba(255, 0, 0, 0.8) !important;
  color: white !important;
}
</style>


