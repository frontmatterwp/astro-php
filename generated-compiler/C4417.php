<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4417 {
public static function f4417($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = C4207::f4207($l2);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
C4136::f4136(($l1 + 12) & 0xFFFFFFFF, $l0, 0, 0);
$t3 = $l0 + 296; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l2 = ord($__astroCompiler_M[$t3]);
} while (false);
do {
do {
do {
$t4 = C4097::f4097($l2);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = (($l2 & 255) !== 31);
if ($t6) { break 2; }
} while (false);
C3604::f3604($l0);
$l2 = 1;
break 2;
} while (false);
do {
$t7 = (($l2 & 254) !== 108);
if ($t7) { break 1; }
$t8 = $l0 + 160; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0 + 328; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
C4183::f4183($l1, $l0);
$t10 = $l0 + 296; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) < 2);
if ($t11) { break 1; }
$t12 = $l0 + 312; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = unpack('V', $__astroCompiler_M, $t12)[1];
if ($t13) { break 1; }
$l2 = 1;
$t14 = $l0 + 160; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 328; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((($l3 + $l4) & 0xFFFFFFFF) === (((unpack('V', $__astroCompiler_M, $t14)[1]) + (unpack('V', $__astroCompiler_M, $t15)[1])) & 0xFFFFFFFF));
if ($t16) { break 2; }
} while (false);
$l2 = 0;
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
