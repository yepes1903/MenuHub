package com.menuhub.stats.dto;

import lombok.Data;
import java.util.Map;

@Data
public class StatsResponse {
    private String status;
    private String timestamp;
    private Map<String, Object> data;
    private String message;
}




