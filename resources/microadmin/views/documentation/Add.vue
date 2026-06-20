<template>
  <v-container>
    <v-row justify="center">
      <v-col cols="12" md="8">
        <v-card>
          <v-card-title>Create New Document</v-card-title>

          <v-card-text>
            <form @submit.prevent="storeDocumentation" enctype="multipart/form-data">
              <!-- Title -->
              <v-text-field
                label="Title *"
                v-model="form.title"
                :error-messages="form.errors.get('title')"
                outlined
                dense
              ></v-text-field>

                <!-- Description with CKEditor -->
                <div class="mb-4">
                <label>Description</label>
                <ckeditor :editor="Editor" v-model="form.description" :config="editorConfig" />
                <has-error :form="form" field="description" />
                </div>

                <!-- Document Upload -->
                <v-file-input
                  v-model="form.documents"
                  label="Upload Documents (PDF, DOC, XLS)"
                  prepend-icon="mdi-file-document"
                  accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                  multiple
                  show-size
                  dense
                  outlined
                  :error-messages="form.errors.get('documents')"
                  @change="onDocumentFilesPicked"
                />

                <!-- Image Upload -->
          `  <v-file-input
              v-model="form.images"
              label="Select Images"
              prepend-icon="mdi-file-image"
              accept="image/png, image/jpeg"
              multiple
              show-size
              dense
              outlined
              :error-messages="form.errors.get('images')"
              @change="onMultipleFilesPicked"
            />`

              <!-- Image Preview -->
              <!-- <v-img
                v-if="form.imageUrl"
                :src="form.imageUrl"
                max-width="200"
                class="my-4"
                contain
              ></v-img> -->
              <v-row v-if="form.imageUrls.length" class="my-4" dense>
                <v-col v-for="(img, index) in form.imageUrls" :key="index" cols="4">
                  <v-img :src="img" max-width="100%" contain></v-img>
                </v-col>
              </v-row>

              <v-btn color="primary" type="submit" :loading="loading" class="mt-4">
                Submit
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
  name: "AddDocument",



  data() {
    return {
      Editor: ClassicEditor,
      form: new Form({
        title: "",
        description: "",
        images: [],
        documents: [],       // store File objects
        imageUrls: [],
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
      acceptedFileTypes: [
      'image/jpeg',
      'image/png',
      'application/pdf',
      'application/msword',                     // .doc
      'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
      'application/vnd.ms-excel',              // .xls
      'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
    ].join(','),

      loading: false,
    };
  },

  methods: {
            onMultipleFilesPicked(files) {
            this.form.images = [];
            this.form.imageUrls = [];

            // Ensure files is an array (in case it's FileList)
            const fileArray = Array.from(files);

            fileArray.forEach(file => {
                this.form.images.push(file);

                const reader = new FileReader();
                reader.onload = e => {
                this.form.imageUrls.push(e.target.result);
                };
                reader.readAsDataURL(file);
            });
            },

            onDocumentFilesPicked(files) {
            this.form.documents = [];
            const fileArray = Array.from(files);
            fileArray.forEach((file) => {
              this.form.documents.push(file);
            });
          },

        storeDocumentation() {
        this.loading = true;
        const formData = new FormData();
        formData.append("title", this.form.title);
        formData.append("description", this.form.description);

        if (this.form.images.length) {
            this.form.images.forEach((img, index) => {
            formData.append(`images[${index}]`, img);  // use array notation
            });
        }

        if (this.form.documents.length) {

            this.form.documents.forEach((doc, index) => {
            formData.append(`documents[${index}]`, doc);
            });
        }

        this.form
            .post("/api/admin/documentation", formData)
            .then((resp) => {
            this.loading = false;
            if (resp.data.status === true) {
                this.$toasted.success(resp.data.message, {
                position: "top-center",
                duration: 4000,
                });
                this.$router.push({ name: "admin_documentation_index" });
            }
            })
            .catch((error) => {
            this.loading = false;
            console.error(error);
            });
        },

  },
};
</script>

<style scoped>
.my-4 {
  margin-top: 1rem;
  margin-bottom: 1rem;
}
</style>
