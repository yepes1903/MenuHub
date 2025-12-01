package com.menuhub.stats.repository;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.jdbc.core.JdbcTemplate;
import org.springframework.stereotype.Repository;

import java.util.HashMap;
import java.util.List;
import java.util.Map;

@Repository
public class StatsRepository {

    @Autowired
    private JdbcTemplate jdbcTemplate;

    /**
     * Prueba la conexión a la base de datos
     */
    public void testConnection() {
        jdbcTemplate.queryForObject("SELECT 1", Integer.class);
    }

    /**
     * Obtiene el total de usuarios
     */
    public Long getTotalUsers() {
        String sql = "SELECT COUNT(*) FROM users";
        return jdbcTemplate.queryForObject(sql, Long.class);
    }

    /**
     * Obtiene el total de tiendas
     */
    public Long getTotalStores() {
        String sql = "SELECT COUNT(*) FROM tiendas";
        return jdbcTemplate.queryForObject(sql, Long.class);
    }

    /**
     * Obtiene tiendas activas
     */
    public Long getActiveStores() {
        String sql = "SELECT COUNT(*) FROM tiendas WHERE estado = 'activo'";
        return jdbcTemplate.queryForObject(sql, Long.class);
    }

    /**
     * Obtiene tiendas pendientes
     */
    public Long getPendingStores() {
        String sql = "SELECT COUNT(*) FROM tiendas WHERE estado = 'pendiente'";
        return jdbcTemplate.queryForObject(sql, Long.class);
    }

    /**
     * Obtiene el total de productos
     */
    public Long getTotalProducts() {
        String sql = "SELECT COUNT(*) FROM productos";
        return jdbcTemplate.queryForObject(sql, Long.class);
    }

    /**
     * Obtiene productos disponibles
     */
    public Long getAvailableProducts() {
        String sql = "SELECT COUNT(*) FROM productos WHERE stock > 0";
        return jdbcTemplate.queryForObject(sql, Long.class);
    }

    /**
     * Obtiene el total de pedidos
     */
    public Long getTotalOrders() {
        String sql = "SELECT COUNT(*) FROM orders";
        return jdbcTemplate.queryForObject(sql, Long.class);
    }

    /**
     * Obtiene pedidos de hoy
     */
    public Long getOrdersToday() {
        String sql = "SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()";
        return jdbcTemplate.queryForObject(sql, Long.class);
    }

    /**
     * Obtiene usuarios por rol
     */
    public Map<String, Integer> getUsersByRole() {
        String sql = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
        List<Map<String, Object>> results = jdbcTemplate.queryForList(sql);
        
        Map<String, Integer> byRole = new HashMap<>();
        for (Map<String, Object> row : results) {
            String role = (String) row.get("role");
            Long count = (Long) row.get("count");
            byRole.put(role, count.intValue());
        }
        
        return byRole;
    }

    /**
     * Obtiene tiendas por categoría
     */
    public Map<String, Integer> getStoresByCategory() {
        String sql = "SELECT categoria, COUNT(*) as count FROM tiendas WHERE estado = 'activo' GROUP BY categoria";
        List<Map<String, Object>> results = jdbcTemplate.queryForList(sql);
        
        Map<String, Integer> byCategory = new HashMap<>();
        for (Map<String, Object> row : results) {
            String categoria = (String) row.get("categoria");
            Long count = (Long) row.get("count");
            byCategory.put(categoria != null ? categoria : "sin_categoria", count.intValue());
        }
        
        return byCategory;
    }
}




