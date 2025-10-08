<template>
  <div class="layout">
    <div class="layout-left">
      <h2 class="panel-title">League Table</h2>
      <table v-if="standings.length > 0" class="standings-table">
        <thead>
          <tr>
            <th>Teams</th>
            <th>PTS</th>
            <th>P</th>
            <th>W</th>
            <th>D</th>
            <th>L</th>
            <th>GD</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="row in standings" :key="row.team">
            <td style="text-align:left">{{ row.team }}</td>
            <td>{{ row.points }}</td>
            <td>{{ row.p }}</td>
            <td>{{ row.w }}</td>
            <td>{{ row.d }}</td>
            <td>{{ row.l }}</td>
            <td>{{ row.gd }}</td>
          </tr>
        </tbody>
      </table>
      <div class="controls">
        <button @click="playAll">Play All</button>
        <button @click="playWeek">Next Week</button>
        <button @click="resetLeague">Reset</button>
      </div>
    </div>

    <div class="layout-center">
      <h2 class="panel-title">Match Results</h2>
      <div v-for="(weekMatches, week) in matches" :key="week" class="week-card">
        <h3>{{ week }}ᵗʰ Week Match Result</h3>
        <div v-for="m in weekMatches" :key="m.id" class="match-item">
          <span>{{ m.home_team }}</span>
          <span>{{ m.home_score }} - {{ m.away_score }}</span>
          <span>{{ m.away_team }}</span>
        </div>
      </div>
    </div>

    <div class="layout-right" v-if="predictions.length > 0">
      <h2 class="panel-title">{{ ordinalWeekTitle }} Week Predictions of Championship</h2>
      <div v-for="p in predictions" :key="p.team" class="prediction-item">
        <span>{{ p.team }}</span>
        <span>{{ p.probability }}%</span>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      standings: [],
      matches: {},
      predictions: []
    }
  },
  mounted() {
    this.fetchData();
  },
  methods: {
    ordinal(n) {
      const s = ["th", "st", "nd", "rd"], v = n % 100;
      return n + (s[(v - 20) % 10] || s[v] || s[0]);
    },
    computeLatestPlayedWeek() {
      let latest = 0;
      for (const [week, weekMatches] of Object.entries(this.matches || {})) {
        const allScored = (weekMatches || []).every(m => typeof m.home_score === 'number' && typeof m.away_score === 'number');
        if (allScored) {
          const w = parseInt(week, 10);
          if (!isNaN(w)) latest = Math.max(latest, w);
        }
      }
      return latest;
    },
    fetchData() {
      axios.get('/league/data').then(res => {
        this.standings = Object.values(res.data.standings || {});
        this.matches = res.data.matches || {};
        this.predictions = res.data.predictions || [];
      });
    },
    playWeek() {
      axios.post('/league/play').then(() => this.fetchData());
    },
    async playAll() {
      // Get current state to determine how many weeks to play
      const response = await axios.get('/league/data');
      const currentMatches = response.data.matches || {};
      const totalWeeks = Object.keys(currentMatches).length;
      
      // Play each week sequentially with 500-milisecond delay
      for (let week = 1; week <= totalWeeks; week++) {
        await this.playWeekWithDelay();
        if (week < totalWeeks) {
          await new Promise(resolve => setTimeout(resolve, 500));
        }
      }
    },
    playWeekWithDelay() {
      return new Promise((resolve) => {
        axios.post('/league/play').then(() => {
          this.fetchData();
          resolve();
        });
      });
    },
    resetLeague() {
      axios.post('/league/reset').then(() => this.fetchData());
    }
  }
  ,
  computed: {
    ordinalWeekTitle() {
      const week = this.computeLatestPlayedWeek();
      return this.ordinal(week || 0);
    }
  }
}
</script>
