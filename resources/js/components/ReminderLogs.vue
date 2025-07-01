<template>
  <div class="reminder-logs">
    <h2>Reminder Logs</h2>

    <div class="filters">
      <div class="filter-group">
        <label>Status</label>
        <select v-model="filters.status">
          <option value="">All</option>
          <option value="sent">Sent</option>
          <option value="failed">Failed</option>
        </select>
      </div>

      <div class="filter-group">
        <label>Date From</label>
        <input type="date" v-model="filters.date_from" />
      </div>

      <div class="filter-group">
        <label>Date To</label>
        <input type="date" v-model="filters.date_to" />
      </div>

      <button @click="applyFilters" class="btn btn-primary">Apply Filters</button>
    </div>

    <div class="stats">
      <div class="stat-card">
        <h3>Total Sent</h3>
        <p>{{ stats.total_sent }}</p>
      </div>
      <div class="stat-card">
        <h3>Successful</h3>
        <p>{{ stats.successful }}</p>
      </div>
      <div class="stat-card">
        <h3>Failed</h3>
        <p>{{ stats.failed }}</p>
      </div>
      <div class="stat-card">
        <h3>Pending</h3>
        <p>{{ stats.pending_questionnaires }}</p>
      </div>
    </div>

    <div class="logs-table">
      <table>
        <thead>
          <tr>
            <th>Patient</th>
            <th>Message</th>
            <th>Status</th>
            <th>Sent At</th>
            <th>Total Reminders</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="log in logs.data" :key="log.id">
            <td>{{ log.patient?.fname }} {{ log.patient?.lname }}</td>
            <td>{{ log.message }}</td>
            <td :class="log.status">{{ log.status }}</td>
            <td>{{ formatDate(log.created_at) }}</td>
            <td>{{ log.total_reminders }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="pagination">
      <button 
        @click="loadLogs(logs.current_page - 1)" 
        :disabled="logs.current_page === 1"
      >
        Previous
      </button>
      <span>Page {{ logs.current_page }} of {{ logs.last_page }}</span>
      <button 
        @click="loadLogs(logs.current_page + 1)" 
        :disabled="logs.current_page === logs.last_page"
      >
        Next
      </button>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      logs: {
        data: [],
        current_page: 1,
        last_page: 1
      },
      stats: {
        total_sent: 0,
        successful: 0,
        failed: 0,
        pending_questionnaires: 0
      },
      filters: {
        status: '',
        date_from: '',
        date_to: ''
      }
    }
  },

  async created() {
    await Promise.all([
      this.loadLogs(),
      this.loadStats()
    ]);
  },

  methods: {
    async loadLogs(page = 1) {
      try {
        const params = {
          page,
          ...this.filters
        };
        const response = await axios.get('/api/reminders/logs', { params });
        this.logs = response.data;
      } catch (error) {
        this.$toast.error('Failed to load logs');
      }
    },

    async loadStats() {
      try {
        const response = await axios.get('/api/reminders/stats');
        this.stats = response.data;
      } catch (error) {
        this.$toast.error('Failed to load stats');
      }
    },

    applyFilters() {
      this.loadLogs(1);
    },

    formatDate(date) {
      return new Date(date).toLocaleString();
    }
  }
}
</script>

<style scoped>
.reminder-logs {
  padding: 20px;
}

.filters {
  display: flex;
  gap: 20px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}

.filter-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.filter-group label {
  font-weight: 500;
}

select, input[type="date"] {
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stat-card {
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  text-align: center;
}

.stat-card h3 {
  margin: 0;
  font-size: 1rem;
  color: #666;
}

.stat-card p {
  margin: 10px 0 0;
  font-size: 2rem;
  font-weight: bold;
}

.logs-table {
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  padding: 12px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

th {
  background: #f8f9fa;
  font-weight: 500;
}

.status {
  text-transform: capitalize;
}

.status.sent {
  color: #28a745;
}

.status.failed {
  color: #dc3545;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
  margin-top: 20px;
}

button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style> 