<style>
    .noticias-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
    .noticia-card { background: #fff; border: 1px solid #d5dde8; border-radius: 10px; overflow: hidden;
                    display: flex; flex-direction: column; transition: box-shadow .15s; }
    .noticia-card:hover, .noticia-card:focus-within { box-shadow: 0 6px 18px rgba(11,47,99,.15); }
    .noticia-capa { display: block; aspect-ratio: 16 / 9; background: linear-gradient(135deg, #1557a8, #0b2f63); overflow: hidden; }
    .noticia-capa img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .noticia-sem-capa { display: block; width: 100%; height: 100%; }
    .noticia-corpo { padding: 1rem 1.1rem 1.2rem; }
    .noticia-corpo time { display: block; font-size: .85rem; color: #4a5568; margin-bottom: .3rem; }
    .noticia-corpo h2 { font-size: 1.2rem; font-weight: 800; line-height: 1.3; margin: 0 0 .5rem; }
    .noticia-corpo h2 a { color: #0b1f3f; text-decoration: none; }
    .noticia-corpo h2 a:hover, .noticia-corpo h2 a:focus-visible { color: #1557a8; text-decoration: underline; }
    .noticia-corpo p { margin: 0; color: #4a5568; font-size: .95rem; line-height: 1.55; }

    .noticia-texto { max-width: 760px; margin: 0 auto; }
    .noticia-foto { display: block; width: 100%; max-height: 440px; object-fit: cover; border-radius: 10px; margin: 0 0 1.6rem; }
    .noticia-texto p { font-size: 1.1rem; line-height: 1.75; color: #1a2233; margin: 0 0 1.1rem; }
    .noticia-voltar { display: inline-block; margin-top: 1rem; font-weight: 700; color: #1557a8; }
    .noticias-outras { margin-top: 3rem; padding-top: 1.5rem; border-top: 3px solid #ffe600; }
    .noticias-outras > h2 { font-size: 1.6rem; font-weight: 800; color: #0b2f63; margin: 0 0 1.2rem; }

    .paginacao { display: flex; flex-wrap: wrap; justify-content: center; gap: .4rem; margin: 2rem 0 .6rem; }
    .paginacao a, .paginacao span { min-width: 2.6rem; padding: .5rem .9rem; text-align: center; border: 1px solid #1557a8;
                                     border-radius: 999px; font-weight: 700; text-decoration: none; color: #1557a8; background: #fff; }
    .paginacao a:hover, .paginacao a:focus-visible { background: #1557a8; color: #fff; }
    .paginacao .ativo { background: #0b2f63; border-color: #0b2f63; color: #fff; }
    .paginacao .desativado { border-color: #cbd5e1; color: #94a3b8; }
    .paginacao-info { text-align: center; color: #4a5568; font-size: .9rem; margin: 0 0 2rem; }
</style>
