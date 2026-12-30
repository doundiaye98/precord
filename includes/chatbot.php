<div class="chatbot">
    <button class="chatbot-toggle" type="button" aria-label="Ouvrir l'assistant" title="Ouvrir l'assistant" aria-expanded="false" aria-controls="chatbot-panel">
        <svg viewBox="0 0 32 32" width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M16 5v3M13 5h6M5 15H3m26 0h-2"/>
            <rect x="5" y="8" width="22" height="18" rx="6"/>
            <circle cx="12" cy="16" r="1" fill="currentColor" stroke="none"/>
            <circle cx="20" cy="16" r="1" fill="currentColor" stroke="none"/>
            <path d="M12 21h8"/>
        </svg>
    </button>
    <section class="chatbot-panel" id="chatbot-panel" aria-labelledby="chatbot-title" hidden>
        <div class="chatbot-header">
            <h2 id="chatbot-title">Assistant P Record</h2>
            <button type="button" class="chatbot-close" aria-label="Fermer l'assistant">&times;</button>
        </div>
        <div class="chatbot-content">
            <p>Bonjour ! Je suis un assistant à réponses prédéfinies. Choisissez un sujet :</p>
            <div class="chatbot-topics" aria-label="Sujets disponibles">
                <button type="button" data-answer="Nous proposons notamment des clips, tournages, montages, post-production et vidéos promotionnelles.">Audiovisuel</button>
                <button type="button" data-answer="Nos services comprennent l'enregistrement studio, la production instrumentale, le mixage, le mastering et l'accompagnement artistique.">Musique</button>
                <button type="button" data-answer="Nous proposons la création de sites web, leur design, leur maintenance et des contenus pour les réseaux sociaux.">Sites et digital</button>
                <button type="button" data-answer="Nous réalisons notamment des identités visuelles, covers, flyers et supports de communication.">Design</button>
                <button type="button" data-answer="Nous proposons notamment la photo, la vidéo, la captation, la sonorisation et la coordination pour vos événements.">Événementiel</button>
                <button type="button" data-answer="Les tarifs dépendent de votre projet. Contactez-nous pour demander un devis adapté à vos besoins.">Tarifs et devis</button>
                <button type="button" data-answer="Décrivez votre projet dans le formulaire de rendez-vous, puis contactez-nous par e-mail ou WhatsApp. Notre équipe confirmera les disponibilités.">Rendez-vous</button>
            </div>
            <p class="chatbot-answer" role="status" aria-live="polite"></p>
            <p>Une autre question ? Notre équipe vous répondra :</p>
            <div class="chatbot-links">
                <a href="rendez-vous.php">Décrire mon projet</a>
                <a href="https://wa.me/33758935554">WhatsApp</a>
                <a href="mailto:papi@precordinternational.com">E-mail</a>
            </div>
        </div>
    </section>
</div>
<script src="js/chatbot.js" defer></script>
