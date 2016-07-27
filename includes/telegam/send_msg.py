#!/usr/bin/python
# -*- coding: utf-8 -*-

import config
import telepot
import sys

bot = telepot.Bot(config.TOKEN)
bot.sendMessage(config.USER_ID, ' '.join(sys.argv[1:]), parse_mode = 'HTML')
