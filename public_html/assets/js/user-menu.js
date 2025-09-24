/**
 * Script global para o menu do usuário
 * Evita conflitos entre diferentes páginas
 */

(function() {
    'use strict';
    
    let userMenuInitialized = false;
    
    function initUserMenu() {
        // Evita inicialização múltipla
        if (userMenuInitialized) {
            return;
        }
        
        const userBtn = document.getElementById('userBtn');
        const userMenu = document.getElementById('userMenu');
        
        if (!userBtn || !userMenu) {
            console.warn('Elementos do menu do usuário não encontrados');
            return;
        }
        
        console.log('Inicializando menu do usuário...');
        
        // Remove event listeners anteriores se existirem
        userBtn.removeEventListener('click', handleUserBtnClick);
        document.removeEventListener('click', handleDocumentClick);
        
        // Adiciona novos event listeners
        userBtn.addEventListener('click', handleUserBtnClick);
        document.addEventListener('click', handleDocumentClick);
        
        userMenuInitialized = true;
        console.log('Menu do usuário inicializado com sucesso');
    }
    
    function handleUserBtnClick(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const userMenu = document.getElementById('userMenu');
        if (!userMenu) return;
        
        console.log('Botão do usuário clicado');
        userMenu.classList.toggle('active');
        
        // Log do estado
        if (userMenu.classList.contains('active')) {
            console.log('Menu aberto');
        } else {
            console.log('Menu fechado');
        }
    }
    
    function handleDocumentClick(e) {
        const userMenu = document.getElementById('userMenu');
        if (!userMenu) return;
        
        if (!e.target.closest('.user-dropdown')) {
            if (userMenu.classList.contains('active')) {
                userMenu.classList.remove('active');
                console.log('Menu fechado (clique fora)');
            }
        }
    }
    
    // Inicializa quando o DOM estiver pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initUserMenu);
    } else {
        initUserMenu();
    }
    
    // Disponibiliza função global para reinicialização se necessário
    window.reinitUserMenu = function() {
        userMenuInitialized = false;
        initUserMenu();
    };
    
})();
