<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4111 {
public static function f4111($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
$t0 = $l1 + 540; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C7114::f7114(unpack('V', $__astroCompiler_M, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
C3604::f3604($l1);
$t4 = $l1 + 296; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = ord($__astroCompiler_M[$t4]);
$t5 = ($l4 === 130);
if ($t5) { break 2; }
do {
$t6 = ($l4 === 166);
if ($t6) { break 1; }
$t7 = (((($l4 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t7) { break 1; }
$t8 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t8) { break 1; }
C3519::f3519(($l2 + 8) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l4 = ord($__astroCompiler_M[$t10]);
break 4;
} while (false);
$l4 = 32;
$t11 = C4575::f4575($l1, $l3, 0);
$l1 = $t11;
break 3;
} while (false);
C4589::f4589($l2, $l1);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l4 = ord($__astroCompiler_M[$t13]);
break 2;
} while (false);
$l4 = 33;
$t14 = C4580::f4580($l1, $l3, 0);
$l1 = $t14;
} while (false);
$t15 = $l0; $t16 = $l4; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l0 + 4; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
