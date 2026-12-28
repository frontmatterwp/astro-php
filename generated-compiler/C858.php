<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C858 {
public static function f858($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, 1082252, 4);
break 5;
} while (false);
$l0 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l0, 1085689, 1);
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C857::f857(($l2 + 20) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
C3367::f3367(($l2 + 8) & 0xFFFFFFFF, ($l2 + 20) & 0xFFFFFFFF);
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C11382::f11382($l0, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
C140::f140(($l2 + 20) & 0xFFFFFFFF);
C11382::f11382($l0, 1085689, 1);
break 4;
} while (false);
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, 1086477, 7);
break 3;
} while (false);
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, 1086484, 12);
break 2;
} while (false);
do {
$t7 = $l1 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = (((((ord($__astroCompiler_M[$t8])) + 4294967291) & 0xFFFFFFFF) & 255) < 2);
if ($t9) { break 1; }
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1083705, 1);
$t10 = $l1 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C793::f793($l0, ((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF);
C11382::f11382($l3, 1080236, 1);
break 2;
} while (false);
C793::f793($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
