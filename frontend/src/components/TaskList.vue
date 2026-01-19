<script>
export default {
  name: "TaskList",
  props: {
    tasks: Array,
    loading: Boolean,
    statusFilter: String,
    pagination: Object,
  },
  emits: [
    "create",
    "edit",
    "delete",
    "filter-change",
    "page-change",
    "update-filter",
  ],
  setup(props, { emit }) {
    const handleFilterChange = (e) => {
      emit("update-filter", e.target.value);
      emit("filter-change");
    };

    return {
      handleFilterChange,
    };
  },
};
</script>

<template>
  <div class="task-list">
    <div class="list-header">
      <h2>Tasks</h2>
      <button @click="$emit('create')" class="btn-primary">
        Create New Task
      </button>
    </div>

    <div class="filters">
      <label>
        Filter by Status:
        <select :value="statusFilter" @change="handleFilterChange">
          <option value="">All</option>
          <option value="pending">Pending</option>
          <option value="in_progress">In Progress</option>
          <option value="completed">Completed</option>
        </select>
      </label>
    </div>

    <div v-if="loading" class="loading">Loading tasks...</div>

    <div v-else-if="tasks.length === 0" class="no-tasks">
      No tasks found. Create one to get started!
    </div>

    <table v-else>
      <thead>
        <tr>
          <th>Title</th>
          <th>Description</th>
          <th>Status</th>
          <th>Due Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="task in tasks" :key="task.id">
          <td>{{ task.title }}</td>
          <td>{{ task.description || "-" }}</td>
          <td>
            <span :class="`status-badge status-${task.status}`">
              {{ task.status.replace("_", " ") }}
            </span>
          </td>
          <td>{{ task.due_date || "-" }}</td>
          <td class="actions">
            <button @click="$emit('edit', task)" class="btn-secondary btn-sm">
              Edit
            </button>
            <button @click="$emit('delete', task.id)" class="btn-danger btn-sm">
              Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="pagination.total > 10" class="pagination">
      <button
        @click="$emit('page-change', pagination.current_page - 1)"
        :disabled="pagination.current_page === 1"
        class="btn-secondary btn-sm"
      >
        Previous
      </button>
      <span class="page-info">
        Page {{ pagination.current_page }} of {{ pagination.last_page }} ({{
          pagination.total
        }}
        total)
      </span>
      <button
        @click="$emit('page-change', pagination.current_page + 1)"
        :disabled="pagination.current_page >= pagination.last_page"
        class="btn-secondary btn-sm"
      >
        Next
      </button>
    </div>
  </div>
</template>

<style scoped>
.task-list {
  padding: 20px;
}

.list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.filters {
  margin-bottom: 20px;
}

.filters label {
  display: flex;
  align-items: center;
  gap: 10px;
}

.filters select {
  width: auto;
  min-width: 200px;
}

.loading,
.no-tasks {
  text-align: center;
  padding: 40px;
  color: #666;
}

.actions {
  display: flex;
  gap: 8px;
}

.btn-sm {
  padding: 4px 8px;
  font-size: 12px;
}

.status-badge {
  padding: 4px 8px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: bold;
  text-transform: capitalize;
}

.status-pending {
  background: #ffc107;
  color: #000;
}

.status-in_progress {
  background: #2196f3;
  color: white;
}

.status-completed {
  background: #4caf50;
  color: white;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 15px;
  margin-top: 20px;
}

.page-info {
  color: #666;
  font-size: 14px;
}

button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>
