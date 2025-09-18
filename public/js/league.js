document.addEventListener('DOMContentLoaded', function(){
  const { createApp } = Vue;
  const app = createApp({
    data() {
      return {
        teams: window.__INITIAL_DATA.teams,
        matches: window.__INITIAL_DATA.matches,
        scores: window.__INITIAL_DATA.scores || {},
        standings: window.__INITIAL_DATA.standings || [],
        predictions: window.__INITIAL_DATA.predictions || null,
        latestWeek: window.__INITIAL_DATA.latestWeek || 0,
        autoTimer: null
      };
    },
    computed: {
      groupedMatches() {
        const grouped = {};
        this.matches.forEach(m => {
          if (!grouped[m.week]) grouped[m.week]=[];
          grouped[m.week].push(m);
        });
        return grouped;
      }
    },
    methods: {
      scoreOf(id) {
        const s = this.scores[id];
        return s ? (s.home + ' - ' + s.away) : 'Not played yet';
      },
      refreshState() {
        axios.get('/league').then(res=>{ location.reload(); }).catch(()=>location.reload());
      },
      playNext() {
        axios.post('/league/play-next').then(()=>this.refreshState()).catch(()=>this.refreshState());
      },
      playAllAuto() {
        // step-by-step until all weeks played
        this.autoTimer = setInterval(()=>{
          axios.post('/league/play-next').then(()=>{
            axios.get('/league').then(()=>{ location.reload(); }).catch(()=>location.reload());
          });
        }, 800);
        setTimeout(()=>{ clearInterval(this.autoTimer); }, 20000);
      },
      playAll() {
        axios.post('/league/play-all').then(()=>this.refreshState()).catch(()=>this.refreshState());
      },
      reset() {
        axios.post('/league/reset').then(()=>this.refreshState()).catch(()=>this.refreshState());
      }
    }
  });
  app.mount('#app');
});
