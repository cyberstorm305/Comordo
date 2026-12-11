<script setup>
import { computed } from 'vue'
import PageHeader from '../Components/PageHeader.vue'
import { useSite } from '@/site.js'
import SiteFooter from '../Components/SiteFooter.vue'

// Structured template copy — have this reviewed by your DPO / legal adviser before launch.
const { isComordo } = useSite()
const allSections = [
  { t: 'Who we are', p: ['Comordo Ltd (company no. 17297466, England and Wales) provides digital assurance products for UK schools and multi-academy trusts. This policy explains how we handle personal data across our website and ImageSafe.'] },
  { t: 'What we collect', p: ['Account data: names, work email addresses, organisation details and login credentials for the staff who use Comordo.', 'Service data: the content our products process on your behalf — published imagery, detected faces and the authorised reference records your organisation manages (ImageSafe), plus review notes, statuses and audit history.', 'Billing data: subscription and invoicing records, processed by Stripe. We never store full card details.'] },
  { t: 'Free website previews', p: ['When you run a free ImageSafe website preview, we collect your email address, the website address you enter, the date you confirmed you are authorised to request the scan, whether you chose to receive marketing emails (and when), and a scrambled form of your IP address. Comordo is the data controller for this information.', 'We use your email address to send your preview confirmation and link, and we may follow up about the findings of that preview. We only send marketing emails about ImageSafe, such as demo invitations and product updates, if you ticked the optional box to receive them; you do not need to agree to marketing to run a preview. We only contact addresses that have been confirmed. You can opt out at any time by emailing hello@comordo.com, and we will stop contacting you and delete your details.', 'A preview is deleted 24 hours after it runs, or 24 hours after you confirm your email if that is later. Addresses that are not confirmed are deleted within 48 hours. Confirmed addresses are kept for up to 24 months.'] },
  { t: 'Biometric and children\u2019s data', p: ['ImageSafe can compare detected faces against reference records your organisation creates and controls. This may constitute biometric data relating to children. Your organisation is the data controller for this processing and is responsible for its lawful basis and any required assessments; Comordo processes it only on your documented instructions, as a processor.'] },
  { t: 'How we use data', p: ['To provide and secure the services, surface observations for staff review, maintain audit histories, manage subscriptions and respond to support requests. Automation surfaces information; decisions are always made by your staff.'] },
  { t: 'Sharing', p: ['We share data only with the sub-processors needed to run the services (hosting, email, payments via Stripe), each under contract. We do not sell personal data.'] },
  { t: 'Newsletter', p: ['If you sign up to our newsletter, we store your email address in Mailchimp, which sends our emails on our behalf. We use it only to email you about Comordo’s products and news. Every email has an unsubscribe link, or email hello@comordo.com and we will remove you.'] },
  { t: 'Retention', p: ['Service data is retained while your subscription is active and made available for export for 30 days after termination, then deleted. Audit histories follow the same schedule unless you ask us to remove them sooner.'] },
  { t: 'Your rights', p: ['Individuals have the usual UK GDPR rights — access, rectification, erasure, restriction, portability and objection. Requests about school-controlled data should go to the school or trust; we support controllers in responding.'] },
  { t: 'Security', p: ['Access to service data is role-based and logged. We review access, encryption and infrastructure controls regularly, and we\u2019re happy to walk data protection teams through the detail on a call.'] },
  { id: 'cookies', t: 'Cookies and analytics', p: ['This website uses cookies that it needs to work, such as keeping forms secure. These are always on.', 'With your permission, we also use Google Analytics, loaded through Google Tag Manager, to understand how people use the site so we can improve it. Analytics cookies are only set if you choose “Accept analytics”; if you reject them or make no choice, they are not set. Google processes this data on our behalf.', 'You can change your choice at any time with “Cookie settings” at the bottom of every page.'] },
  { t: 'Contact', p: ['Privacy questions: hello@comordo.com. You can also complain to the ICO, though we\u2019d welcome the chance to resolve concerns first.'] },
]
const sections = computed(() => allSections.filter(s => (isComordo.value ? s.t !== 'Free website previews' : s.t !== 'Newsletter')))
</script>

<template>
  <div class="min-h-screen">
    <PageHeader />
    <section class="border-b border-sand">
      <div class="container-site max-w-[880px] py-[clamp(48px,8vw,80px)] flex flex-col gap-10">
        <div class="flex flex-col gap-4">
          <div class="eyebrow">Legal</div>
          <h1 class="text-[clamp(30px,5vw,44px)] font-bold tracking-[-0.025em] m-0">Privacy Policy</h1>
          <p class="font-mono text-xs text-mist m-0">Template copy · last updated August 2026 · review with your DPO before launch</p>
        </div>
        <div v-for="(s, i) in sections" :id="s.id" :key="s.t" class="flex flex-col gap-3 border-t border-sand pt-8 scroll-mt-24">
          <span class="font-mono text-xs text-copper">{{ String(i + 1).padStart(2, '0') }}</span>
          <h2 class="text-[clamp(20px,3vw,25px)] font-bold tracking-[-0.02em] m-0">{{ s.t }}</h2>
          <p v-for="(para, j) in s.p" :key="j" class="text-[15px] leading-relaxed text-slate m-0 text-pretty">{{ para }}</p>
        </div>
      </div>
    </section>
    <SiteFooter />
  </div>
</template>
