<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C324 {
public static function f324($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l6 = ($__astroCompiler_G0 - 336) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
do {
$t0 = ($l1 < 2);
if ($t0) { break 1; }
$l22 = $l1;
$l23 = __divu64(4611686018427387904, $l22);
$l22 = ((int)(((__mul64($l23, $l22)) !== 4611686018427387904)));
do {
do {
$t1 = ($l1 < 4097);
if ($t1) { break 1; }
$t2 = C11832::f11832($l1);
$l7 = $t2;
break 2;
} while (false);
$l8 = ($l1 - ($l1 >> (1 & 31))) & 0xFFFFFFFF;
$l7 = (($l8 < 64)) ? $l8 : 64;
} while (false);
$l22 = __add64($l23, $l22);
$l9 = ((($l6 + 270) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l10 = ((($l6 + 4) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l11 = 0;
$l12 = 1;
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l13 = 0;
$l14 = 1;
do {
$l15 = (int)(($l1 > $l11));
$t3 = ($l15 === 0);
if ($t3) { break 1; }
$t4 = C581::f581(($l0 + (__mul32($l11, 28))) & 0xFFFFFFFF, ($l1 - $l11) & 0xFFFFFFFF, $l2, $l3, $l7, $l4, $l5);
$l14 = $t4;
$l13 = ((__clz64(((__mul64($l22, (((($l14 >> (1 & 31)) + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)))) ^ (__mul64((__add64(((($l11 - ($l12 >> (1 & 31))) & 0xFFFFFFFF)), $l11)), $l22))))) & 0xFFFFFFFF);
} while (false);
$l16 = ($l10 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t5 = ($l8 < 2);
if ($t5) { break 1; }
$t6 = (($l9 + $l8) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) >= $l13);
if ($t7) { break 2; }
} while (false);
$t8 = (($l16 + 4) & 0xFFFFFFFF); $t9 = $l12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = (((($l9 + $l8) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); $t11 = $l13; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$t12 = ($l15 === 0);
if ($t12) { break 2; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l11 = (($l14 >> (1 & 31)) + $l11) & 0xFFFFFFFF;
$l12 = $l14;
continue 6;
} while (false);
do {
do {
do {
$t13 = $l16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l17 = unpack('V', $__astroCompiler_M, $t13)[1];
$l18 = $l17 >> (1 & 31);
$l19 = $l12 >> (1 & 31);
$l20 = ($l18 + $l19) & 0xFFFFFFFF;
$t14 = ($l20 > $l3);
if ($t14) { break 1; }
$t15 = ((($l17 | $l12) & 1) === 0);
if ($t15) { break 2; }
} while (false);
$l21 = ($l0 + (__mul32((($l11 - $l20) & 0xFFFFFFFF), 28))) & 0xFFFFFFFF;
$t16 = (($l17 & 1) === 0);
if ($t16) { break 2; }
break 4;
} while (false);
$l12 = ($l20 << (1 & 31)) & 0xFFFFFFFF;
break 4;
} while (false);
C587::f587($l21, $l18, $l2, $l3, $l5);
break 2;
} while (false);
$t17 = $l12 & 1;
if ($t17) { break 5; }
C587::f587($l0, $l1, $l2, $l3, $l5);
break 5;
} while (false);
do {
$t18 = $l12 & 1;
if ($t18) { break 1; }
C587::f587(($l21 + (__mul32($l18, 28))) & 0xFFFFFFFF, $l19, $l2, $l3, $l5);
} while (false);
C589::f589($l21, $l20, $l2, $l3, $l18, $l8);
$l12 = (($l20 << (1 & 31)) & 0xFFFFFFFF) | 1;
} while (false);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l16 = ($l16 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l6 + 336) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
