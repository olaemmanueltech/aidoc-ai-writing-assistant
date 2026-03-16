var monthlySubscriptionsChart = function() {"use strict";
var monthlySubscriptionsChartHandler = function() {
const ctx = document.getElementById('monthlySubscriptionsChart').getContext('2d');
const monthlySubscriptionsChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: MONTHNAME,
        datasets: [{
            label: SUBSCRIPTIONSLABEL,
            data: SUBSCRIPTIONS,
            borderColor: [
                'rgba(0,0,255,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			monthlySubscriptionsChartHandler();
		}
	};
}();

var dailySubscriptionsChart = function() {"use strict";
var dailySubscriptionsChartHandler = function() {
const ctx = document.getElementById('dailySubscriptionsChart').getContext('2d');
const dailySubscriptionsChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: DAY,
        datasets: [{
            label: SUBSCRIPTIONSLABEL,
            data: DAILYSUBSCRIPTIONS,
            borderColor: [
                'rgba(0,0,255,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			dailySubscriptionsChartHandler();
		}
	};
}();

var monthlyUsersChart = function() {"use strict";
var monthlyUsersChartHandler = function() {
const ctx = document.getElementById('monthlyUsersChart').getContext('2d');
const monthlyUsersChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: MONTHNAME,
        datasets: [{
            label: USERSLABEL,
            data: USERS,
            borderColor: [
                'rgba(0,255,0,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			monthlyUsersChartHandler();
		}
	};
}();

var dailyUsersChart = function() {"use strict";
var dailyUsersChartHandler = function() {
const ctx = document.getElementById('dailyUsersChart').getContext('2d');
const dailyUsersChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: DAY,
        datasets: [{
            label: USERSLABEL,
            data: DAILYUSERS,
            borderColor: [
                'rgba(0,255,0,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			dailyUsersChartHandler();
		}
	};
}();

var monthlyDocumentsChart = function() {"use strict";
var monthlyDocumentsChartHandler = function() {
const ctx = document.getElementById('monthlyDocumentsChart').getContext('2d');
const monthlyDocumentsChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: MONTHNAME,
        datasets: [{
            label: DOCUMENTSLABEL,
            data: DOCUMENTS,
            borderColor: [
                'rgba(255,165,0,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			monthlyDocumentsChartHandler();
		}
	};
}();

var dailyDocumentsChart = function() {"use strict";
var dailyDocumentsChartHandler = function() {
const ctx = document.getElementById('dailyDocumentsChart').getContext('2d');
const dailyDocumentsChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: DAY,
        datasets: [{
            label: DOCUMENTSLABEL,
            data: DAILYDOCUMENTS,
            borderColor: [
                'rgba(255,165,0,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			dailyDocumentsChartHandler();
		}
	};
}();

var monthlyWordsChart = function() {"use strict";
var monthlyWordsChartHandler = function() {
const ctx = document.getElementById('monthlyWordsChart').getContext('2d');
const monthlyWordsChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: MONTHNAME,
        datasets: [{
            label: WORDSLABEL,
            data: WORDS,
            borderColor: [
                'rgba(128,0,128,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			monthlyWordsChartHandler();
		}
	};
}();

var dailyWordsChart = function() {"use strict";
var dailyWordsChartHandler = function() {
const ctx = document.getElementById('dailyWordsChart').getContext('2d');
const dailyWordsChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: DAY,
        datasets: [{
            label: WORDSLABEL,
            data: DAILYWORDS,
            borderColor: [
                'rgba(128,0,128,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			dailyWordsChartHandler();
		}
	};
}();

var monthlyUsageChart = function() {"use strict";
var monthlyUsageChartHandler = function() {
const ctx = document.getElementById('monthlyUsageChart').getContext('2d');
const monthlyUsageChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: MONTHNAME,
        datasets: [{
            label: WORDSLABEL,
            data: USAGE,
            borderColor: [
                'rgba(0,255,255,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			monthlyUsageChartHandler();
		}
	};
}();

var dailyUsageChart = function() {"use strict";
var dailyUsageChartHandler = function() {
const ctx = document.getElementById('dailyUsageChart').getContext('2d');
const dailyUsageChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: DAY,
        datasets: [{
            label: WORDSLABEL,
            data: DAILYUSAGE,
            borderColor: [
                'rgba(0,255,255,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			dailyUsageChartHandler();
		}
	};
}();

var monthlyImagesChart = function() {"use strict";
var monthlyImagesChartHandler = function() {
const ctx = document.getElementById('monthlyImagesChart').getContext('2d');
const monthlyImagesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: MONTHNAME,
        datasets: [{
            label: IMAGESLABEL,
            data: IMAGES,
            borderColor: [
                'rgba(255,0,255,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			monthlyImagesChartHandler();
		}
	};
}();

var dailyImagesChart = function() {"use strict";
var dailyImagesChartHandler = function() {
const ctx = document.getElementById('dailyImagesChart').getContext('2d');
const dailyImagesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: DAY,
        datasets: [{
            label: IMAGESLABEL,
            data: DAILYIMAGES,
            borderColor: [
                'rgba(255,0,255,0.75)'
            ],
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
	};
	return {
		//main function to initiate template pages
		init: function() {
			dailyImagesChartHandler();
		}
	};
}();
