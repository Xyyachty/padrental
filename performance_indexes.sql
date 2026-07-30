-- =====================================================
-- DATABASE PERFORMANCE OPTIMIZATION - INDEXES
-- Vista Living Rental Management System
-- Created: March 13, 2026
-- =====================================================
-- This file documents the performance indexes that have
-- been added to optimize common queries.
-- =====================================================

USE rental_db;

-- =====================================================
-- BOOKINGS TABLE INDEXES
-- =====================================================
-- These indexes optimize the most frequently executed queries

-- Index on pad_id: Used for JOIN operations with pads table
-- and filtering bookings by pad
CREATE INDEX IF NOT EXISTS idx_pad_id ON bookings(pad_id);

-- Index on created_at: Used for sorting and date range queries
CREATE INDEX IF NOT EXISTS idx_created_at ON bookings(created_at);

-- Composite index on status + created_at DESC
-- Optimizes: WHERE status = 'X' ORDER BY created_at DESC
CREATE INDEX IF NOT EXISTS idx_status_created ON bookings(status, created_at DESC);

-- =====================================================
-- QUERY PERFORMANCE NOTES
-- =====================================================
-- 
-- The following queries benefit from these indexes:
--
-- 1. apartmentmanagement() page:
--    Query: SELECT * FROM bookings WHERE status = 'approved'
--    Benefits from: idx_status index (already existed)
--
-- 2. getPadsWithCaretaker() JOIN:
--    Query: SELECT pads.* FROM pads 
--           LEFT JOIN caretakers ON caretakers.id = pads.caretaker_id
--    Benefits from: idx_caretaker_id on pads (already indexed)
--
-- 3. Occupied pads calculation:
--    Query: SELECT pad_id FROM bookings WHERE status = 'approved'
--    Benefits from: idx_pad_id (newly added)
--
-- =====================================================
-- DATABASE OPTIMIZATION PERFORMED
-- =====================================================
-- Tables optimized: bookings, pads, caretakers
-- This reclaims unused space and rebuilds indexes
-- OPTIMIZE TABLE bookings;
-- OPTIMIZE TABLE pads;
-- OPTIMIZE TABLE caretakers;

-- =====================================================
-- VERIFICATION QUERIES
-- =====================================================
-- To verify indexes are in place, run:
-- SHOW INDEXES FROM bookings WHERE Key_name LIKE 'idx_%';
-- SHOW INDEXES FROM pads WHERE Key_name LIKE 'idx_%';
-- SHOW INDEXES FROM caretakers WHERE Key_name LIKE 'idx_%';
