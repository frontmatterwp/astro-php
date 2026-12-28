<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6013 {
public static function f6013($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
break 2;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
} while (false);
C6039::f6039(($l2 + 8) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l3 >= $l4);
if ($t6) { break 1; }
C6019::f6019(($l2 + 16) & 0xFFFFFFFF, $l1, $l4, $l3, 1160420);
$t7 = $l2 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 28; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C6022::f6022($l0, unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1]);
} while (false);
C6039::f6039($l2, $l0);
do {
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = C6080::f6080(unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1], $l1, $l4);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
C6026::f6026($l0, 1);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
