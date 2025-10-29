<nav>
    <h2><a href="?command=home">home</a></h2>
    <h2><a href="?command=collection">collections</a></h2>
    <h2><a href="?command=read-list">read-list</a></h2>
    <h2><a href="?command=review">reviews</a></h2>
    <h2><a href="?command=profile">profile</a></h2>

    <?php if (isset($_SESSION["username"])): ?>
        <h2><a href="?command=logout">logout</a></h2>
    <?php else: ?>
        <h2><a href="?command=login">login</a></h2>
    <?php endif; ?>
</nav>
