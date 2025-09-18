<template>
  <div>
    <!-- Controls -->
    <div class="controls">
      <button @click="playWeek">▶️ Play Next Week</button>
      <button @click="playAll">⏩ Play All</button>
      <button @click="resetLeague">🔄 Reset</button>
    </div>

    <!-- Standings -->
    <h2>🏆 Standings</h2>
    <table v-if="standings.length > 0" class="standings-table">
      <thead>
        <tr>
          <th>Team</th>
          <th>Points</th>
          <th>GF</th>
          <th>GA</th>
          <th>GD</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="row in standings" :key="row.team">
          <td>{{ row.team }}</td>
          <td>{{ row.points }}</td>
          <td>{{ row.gf }}</td>
          <td>{{ row.ga }}</td>
          <td>{{ row.gd }}</td>
        </tr>
      </tbody>
    </table>

    <!-- Matches -->
    <div class="matches">
      <h2>📅 Matches by Week</h2>
      <table v-for="(weekMatches, week) in matches" :key="week" class="standings-table">
        <thead>
          <tr>
            <th colspan="3">Week {{ week }}</th>
          </tr>
          <tr>
            <th>Home</th>
            <th>Score</th>
            <th>Away</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="m in weekMatches" :key="m.id">
            <td>{{ m.home_team }}</td>
            <td>{{ m.home_score }} - {{ m.away_score }}</td>
            <td>{{ m.away_team }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Predictions -->
    <div class="predictions" v-if="predictions.length > 0">
      <h2>🔮 Predictions</h2>
      <table class="standings-table">
        <thead>
          <tr>
            <th>Team</th>
            <th>Probability</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in predictions" :key="p.team">
            <td>{{ p.team }}</td>
            <td>{{ p.probability }}%</td>
          </tr>
        </tbody>
      </table>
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
    playAll() {
      axios.post('/league/play-all').then(() => this.fetchData());
    },
    resetLeague() {
      axios.post('/league/reset').then(() => this.fetchData());
    }
  }
}
</script>
