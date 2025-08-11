<img src="<?= htmlspecialchars($edit_product['image_url']) ?>" class="product-thumbnail-preview">
                <?php endif; ?>

                <button type="submit" name="save_product" class="btn btn-primary">Lưu Sản phẩm</button>
                <a href="manage_products.php" class="btn btn-secondary">Hủy</a>
            </form>
        </div>

        <h2>Danh sách Sản phẩm</h2>
        <table class="user-table">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên món ăn</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($product = $all_products_result->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-thumbnail"></td>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= number_format($product['price']) ?>đ</td>
                    <td><?= htmlspecialchars($product['category']) ?></td>
                    <td>
                        <a href="manage_products.php?action=edit&id=<?= $product['id'] ?>" class="btn btn-primary">Sửa</a>
                        <a href="manage_products.php?action=delete&id=<?= $product['id'] ?>" class="btn-delete" onclick="return confirm('Bạn chắc chắn muốn xóa món ăn này?');">Xóa</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>