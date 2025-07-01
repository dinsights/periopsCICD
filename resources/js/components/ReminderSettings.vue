<template>
  <div class="reminder-settings">
    <h2>Reminder Settings</h2>
    
    <form @submit.prevent="updateSettings" class="settings-form">
      <div class="form-group">
        <label>Business Hours</label>
        <div class="time-inputs">
          <input 
            type="time" 
            v-model="settings.business_start_time" 
            required
          />
          <span>to</span>
          <input 
            type="time" 
            v-model="settings.business_end_time" 
            required
          />
        </div>
      </div>

      <div class="form-group">
        <label>Reminder Frequency (minutes)</label>
        <input 
          type="number" 
          v-model="settings.reminder_frequency" 
          min="1"
          required
        />
      </div>

      <div class="form-group">
        <label>Reminder Template</label>
        <textarea 
          v-model="settings.template_text" 
          rows="4"
          required
          placeholder="Enter reminder template with placeholders like {user_name} and {due_date}"
        ></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Save Settings</button>
    </form>

    <div class="preview-section">
      <h3>Template Preview</h3>
      <div class="preview-box">
        {{ formatPreview(settings.template_text) }}
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      settings: {
        business_start_time: '',
        business_end_time: '',
        reminder_frequency: 60,
        template_text: ''
      }
    }
  },

  async created() {
    await this.loadSettings();
  },

  methods: {
    async loadSettings() {
      try {
        const response = await axios.get('/api/reminders/settings');
        this.settings = response.data;
      } catch (error) {
        this.$toast.error('Failed to load settings');
      }
    },

    async updateSettings() {
      try {
        await axios.put('/api/reminders/settings', this.settings);
        this.$toast.success('Settings updated successfully');
      } catch (error) {
        this.$toast.error('Failed to update settings');
      }
    },

    formatPreview(template) {
      return template
        .replace('{user_name}', 'John Doe')
        .replace('{due_date}', new Date().toLocaleString());
    }
  }
}
</script>

<style scoped>
.reminder-settings {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
}

.settings-form {
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
}

.time-inputs {
  display: flex;
  align-items: center;
  gap: 10px;
}

input[type="time"],
input[type="number"],
textarea {
  width: 100%;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
}

textarea {
  resize: vertical;
}

.preview-section {
  margin-top: 30px;
  padding: 20px;
  background: #f8f9fa;
  border-radius: 8px;
}

.preview-box {
  padding: 15px;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 4px;
  margin-top: 10px;
  white-space: pre-wrap;
}
</style> 