<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5522 {
public static function f5522($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
C5426::f5426($l0, 68, $l1);
$t0 = $l0 + 112; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 104; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 112; $t3 = unpack('V', $__astroCompiler_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
$t4 = $l1 + 64; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (ord($__astroCompiler_M[$t4])) & 1;
if ($t5) { break 1; }
C5901::f5901($l1, $l0);
} while (false);
$t6 = C6200::f6200($l1);
C5427::f5427($l0, $l2 | $t6, ($l1 + 60) & 0xFFFFFFFF);
do {
$t7 = C6198::f6198($l1);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
C5901::f5901($l1, $l0);
} while (false);
do {
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) === 0);
if ($t10) { break 1; }
C5564::f5564($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t11 = $l1 + 36; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
C5429::f5429($l0, $l2);
} while (false);
do {
$t13 = $l1 + 40; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l2 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
C5432::f5432($l0, $l2);
} while (false);
$t15 = $l1 + 44; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C5430::f5430($l0, unpack('V', $__astroCompiler_M, $t15)[1]);
do {
$t16 = $l1 + 48; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l2 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l2 === 0);
if ($t17) { break 1; }
C5431::f5431($l0, $l2);
} while (false);
do {
do {
$t18 = $l1 + 44; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C6163::f6163(unpack('V', $__astroCompiler_M, $t18)[1]);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = $l1 + 48; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 2; }
} while (false);
C5795::f5795($l0);
} while (false);
do {
$t23 = $l1 + 52; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l2 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l2 === 0);
if ($t24) { break 1; }
C5554::f5554($l0, $l2);
} while (false);
C5428::f5428($l0);
do {
$t25 = $l0 + 322; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) !== 1);
if ($t26) { break 1; }
$t27 = $l0 + 116; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ord($__astroCompiler_M[$t27]);
if ($t28) { break 1; }
C5865::f5865($l1, $l0);
} while (false);
C5445::f5445($l0);
$t29 = $l0 + 112; $t30 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
