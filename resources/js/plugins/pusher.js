import Pusher from 'pusher-js'

Pusher.logToConsole = true // Optional: For debugging

export const pusher = new Pusher('574fb270ddd6ebde143f', {
  cluster: 'us2',
  encrypted: true,
})
