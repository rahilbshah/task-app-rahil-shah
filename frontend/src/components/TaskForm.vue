<script>
import { ref, onMounted } from "vue";

export default {
  name: "TaskForm",
  props: {
    task: Object,
  },
  emits: ["save", "cancel"],
  setup(props, { emit }) {
    const formData = ref({
      title: "",
      description: "",
      status: "pending",
      due_date: "",
    });

    const errors = ref({});

    onMounted(() => {
      if (props.task) {
        formData.value = {
          title: props.task.title || "",
          description: props.task.description || "",
          status: props.task.status || "pending",
          due_date: props.task.due_date || "",
        };
      }
    });

    const validate = () => {
      errors.value = {};

      if (!formData.value.title) {
        errors.value.title = "Title is required";
      }

      if (!formData.value.status) {
        errors.value.status = "Status is required";
      }

      return Object.keys(errors.value).length === 0;
    };

    const handleSubmit = () => {
      if (validate()) {
        emit("save", formData.value);
      }
    };

    return {
      formData,
      errors,
      handleSubmit,
    };
  },
};
</script>

<template>
  <div class="task-form">
    <h2>{{ task ? "Edit Task" : "Create New Task" }}</h2>

    <form @submit.prevent="handleSubmit">
      <div class="form-group">
        <label for="title">Title *</label>
        <input
          id="title"
          v-model="formData.title"
          type="text"
          placeholder="Enter task title"
          maxlength="255"
        />
        <span v-if="errors.title" class="error-text">{{ errors.title }}</span>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea
          id="description"
          v-model="formData.description"
          rows="4"
          placeholder="Enter task description"
        ></textarea>
      </div>

      <div class="form-group">
        <label for="status">Status *</label>
        <select id="status" v-model="formData.status">
          <option value="pending">Pending</option>
          <option value="in_progress">In Progress</option>
          <option value="completed">Completed</option>
        </select>
        <span v-if="errors.status" class="error-text">{{ errors.status }}</span>
      </div>

      <div class="form-group">
        <label for="due_date">Due Date</label>
        <input id="due_date" v-model="formData.due_date" type="date" />
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary">
          {{ task ? "Update" : "Create" }} Task
        </button>
        <button type="button" @click="$emit('cancel')" class="btn-cancel">
          Cancel
        </button>
      </div>
    </form>
  </div>
</template>

<style scoped>
.task-form {
  padding: 20px;
}

h2 {
  margin-bottom: 20px;
}

.form-group {
  margin-bottom: 15px;
}

label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #333;
}

.error-text {
  color: #f44336;
  font-size: 12px;
  display: block;
  margin-top: 5px;
}

.form-actions {
  display: flex;
  gap: 10px;
  margin-top: 20px;
}
</style>
