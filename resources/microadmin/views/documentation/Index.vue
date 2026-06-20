<template>
  <div>
    <!-- ============= Section All Form Area Start =============== -->
    <section>
      <div class="form-area">
        <div class="section-container">
          <v-row>
            <v-col cols="12">
              <div class="d-flex justify-space-between align-center mb-4">
                <router-link :to="{ name: 'admin_documentation_add' }">
                  <v-btn color="success" dark>Add Document</v-btn>
                </router-link>
              </div>

              <v-card>
                <v-card-title>
                  <h4 class="mb-0">Document List</h4>
                </v-card-title>

                <v-card-text>
                  <v-data-table
                    :headers="headers"
                    :items="documents"
                    :items-per-page="10"
                    class="elevation-1"
                  >
                    <template #item.description="{ item }">
                      <v-btn small color="info" @click="showDescription(item.description)">
                        View
                      </v-btn>
                    </template>

                    <template #item.documents="{ item }">
                    <v-btn small color="info" @click="showDocuments(item.documents)">View Docs</v-btn>
                  </template>

                    <template #item.images="{ item }">
                      <v-btn small color="info" @click="showImages(item.images)">View Images</v-btn>
                    </template>

                    <template #item.actions="{ item }">
                      <router-link :to="{ name: 'admin_documentation_edit', params: { id: item.id } }">
                        <v-btn small color="primary" class="mr-2">Edit</v-btn>
                      </router-link>

                      <v-btn small color="error" @click="deleteDocument(item.id)">
                        Delete
                      </v-btn>
                    </template>
                  </v-data-table>
                </v-card-text>
              </v-card>
            </v-col>
          </v-row>

          <!-- Description Modal -->
          <v-dialog v-model="showDescriptionModal" max-width="600px">
            <v-card>
              <v-card-title class="text-h6">Document Description</v-card-title>
              <v-card-text v-html="selectedDescription"></v-card-text>
              <v-card-actions>
                <v-spacer />
                <v-btn text @click="showDescriptionModal = false">Close</v-btn>
              </v-card-actions>
            </v-card>
          </v-dialog>

          <!-- Image Modal -->
          <v-dialog v-model="showImagesModal" max-width="800px">
            <v-card>
              <v-card-title>
                <span class="text-h6">Document Images</span>
              </v-card-title>
              <v-card-text>
                <v-row dense>
                  <v-col
                    v-for="(img, i) in selectedImages"
                    :key="i"
                    cols="4"
                    class="d-flex justify-center"
                  >
                    <v-img :src="base_url + img" max-width="100%" contain />
                  </v-col>
                </v-row>
              </v-card-text>
              <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn text @click="showImagesModal = false">Close</v-btn>
              </v-card-actions>
            </v-card>
          </v-dialog>

            <v-dialog v-model="showDocumentsModal" max-width="800px">
            <v-card>
                <v-card-title>
                <span class="text-h6">Document Files</span>
                </v-card-title>
                <v-card-text>
                <v-row dense>
                    <v-col
                    v-for="(doc, i) in selectedDocuments"
                    :key="i"
                    cols="12"
                    class="d-flex align-center"
                    >
                    <v-icon left class="mr-2">mdi-file-document</v-icon>
                    <a :href="base_url + doc" target="_blank">{{ getFileName(doc) }}</a>
                    </v-col>
                </v-row>
                </v-card-text>
                <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn text @click="showDocumentsModal = false">Close</v-btn>
                </v-card-actions>
            </v-card>
            </v-dialog>


        </div>
      </div>
    </section>
    <!-- ============= Section All Form Area End =============== -->
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "DocumentationIndex",
  data() {
    return {
      documents: [],
      headers: [
        { text: "ID", value: "id" },
        { text: "Title", value: "title" },
        { text: "Description", value: "description" },
        { text: "Documents", value: "documents" },
        { text: "Images", value: "images" },
        { text: "Actions", value: "actions", sortable: false },
      ],
      showDescriptionModal: false,
      selectedDescription: "",

      showImagesModal: false,
      selectedImages: [],

      showDocumentsModal: false,
      selectedDocuments: [],

      base_url: this.$store.state.image_base_link, // adjust if needed
    };
  },
  methods: {
    async fetchDocuments() {
      try {
        const response = await axios.get("/api/admin/documentation");
        if (response.data.status) {
          this.documents = response.data.data;
        } else {
          console.error("Failed to load documents");
        }
      } catch (error) {
        console.error("Error fetching documents:", error);
      }
    },

    deleteDocument(id) {
      if (confirm("Are you sure you want to delete this document?")) {
        axios
          .delete(`/api/admin/documentation/${id}`)
          .then((response) => {
            this.$toasted.show(response.data.message, {
              type: "success",
              position: "top-center",
              duration: 3000,
            });
            this.fetchDocuments();
          })
          .catch((error) => {
            console.error("Delete failed:", error);
          });
      }
    },

    showDescription(description) {
      this.selectedDescription = description;
      this.showDescriptionModal = true;
    },

    showImages(images) {
      this.selectedImages = images;
      this.showImagesModal = true;
    },
    showDocuments(documents) {
    this.selectedDocuments = documents;
    this.showDocumentsModal = true;
    },

    getFileName(path) {
    return path.split("/").pop();
    },
  },
  mounted() {
    this.fetchDocuments();
  },
};
</script>
