#!/usr/bin/python
# -*- coding: utf-8 -*-

import config
import telepot
import sys
import urllib2

f = urllib2.urlopen(config.URL_TO_RRD_GRAPH + 'graph_day_' + sys.argv[1] + '.png')
bot = telepot.Bot(config.TOKEN)
bot.sendPhoto(config.USER_ID, ('1_day.png', f), ' '.join(sys.argv[2:]))
