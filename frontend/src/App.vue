<script>
import { ref, onMounted } from "vue";
import { taskService } from "./services/taskService";
import TaskList from "./components/TaskList.vue";
import TaskForm from "./components/TaskForm.vue";

export default {
  name: "App",
  components: {
    TaskList,
    TaskForm,
  },
  setup() {
    const tasks = ref([]);
    const loading = ref(false);
    const error = ref(null);
    const showForm = ref(false);
    const editingTask = ref(null);
    const statusFilter = ref("");
    const pagination = ref({});

    const fetchTasks = async (page = 1) => {
      loading.value = true;
      error.value = null;
      try {
        const response = await taskService.getTasks(
          statusFilter.value || null,
          page,
        );
        tasks.value = response.data.data;
        pagination.value = response.data.meta;
      } catch (err) {
        error.value = "Failed to load tasks";
        console.error(err);
      } finally {
        loading.value = false;
      }
    };

    const handleCreateTask = () => {
      editingTask.value = null;
      showForm.value = true;
    };

    const handleEditTask = (task) => {
      editingTask.value = task;
      showForm.value = true;
    };

    const handleDeleteTask = async (id) => {
      if (!confirm("Are you sure you want to delete this task?")) return;

      try {
        await taskService.deleteTask(id);
        await fetchTasks();
      } catch (err) {
        alert("Failed to delete task");
        console.error(err);
      }
    };

    const handleSaveTask = async (taskData) => {
      try {
        if (editingTask.value) {
          await taskService.updateTask(editingTask.value.id, taskData);
        } else {
          await taskService.createTask(taskData);
        }
        showForm.value = false;
        editingTask.value = null;
        await fetchTasks();
      } catch (err) {
        alert(
          "Failed to save task: " +
            (err.response?.data?.message || err.message),
        );
        console.error(err);
      }
    };

    const handleCancelForm = () => {
      showForm.value = false;
      editingTask.value = null;
    };

    const handleFilterChange = async () => {
      await fetchTasks();
    };

    const handlePageChange = async (page) => {
      await fetchTasks(page);
    };

    onMounted(() => {
      fetchTasks();
    });

    return {
      tasks,
      loading,
      error,
      showForm,
      editingTask,
      statusFilter,
      pagination,
      fetchTasks,
      handleCreateTask,
      handleEditTask,
      handleDeleteTask,
      handleSaveTask,
      handleCancelForm,
      handleFilterChange,
      handlePageChange,
    };
  },
};
</script>

<template>
  <div id="app">
    <header>
      <h1>Task Management Application</h1>
    </header>

    <main>
      <div v-if="error" class="error">{{ error }}</div>

      <TaskForm
        v-if="showForm"
        :task="editingTask"
        @save="handleSaveTask"
        @cancel="handleCancelForm"
      />

      <TaskList
        v-else
        :tasks="tasks"
        :loading="loading"
        :statusFilter="statusFilter"
        :pagination="pagination"
        @create="handleCreateTask"
        @edit="handleEditTask"
        @delete="handleDeleteTask"
        @filter-change="handleFilterChange"
        @page-change="handlePageChange"
        @update-filter="(value) => (statusFilter = value)"
      />
    </main>
  </div>
</template>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: Arial, sans-serif;
  background: #f5f5f5;
  padding: 20px;
}

#app {
  max-width: 1200px;
  margin: 0 auto;
}

header {
  background: #333;
  color: white;
  padding: 20px;
  margin-bottom: 20px;
  border-radius: 4px;
}

h1 {
  font-size: 24px;
}

main {
  background: white;
  padding: 20px;
  border-radius: 4px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.error {
  background: #f44336;
  color: white;
  padding: 10px;
  margin-bottom: 20px;
  border-radius: 4px;
}

button {
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
}

button:hover {
  opacity: 0.8;
}

.btn-primary {
  background: #4caf50;
  color: white;
}

.btn-secondary {
  background: #2196f3;
  color: white;
}

.btn-danger {
  background: #f44336;
  color: white;
}

.btn-cancel {
  background: #999;
  color: white;
}

input,
select,
textarea {
  width: 100%;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
}

input:focus,
select:focus,
textarea:focus {
  outline: none;
  border-color: #4caf50;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th,
td {
  padding: 12px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

th {
  background: #f5f5f5;
  font-weight: bold;
}
</style>
