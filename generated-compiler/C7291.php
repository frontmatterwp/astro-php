<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7291 {
public static function f7291($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t0 = ($l2 >= $l1);
if ($t0) { break 1; }
$t1 = (($l0 + $l2) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = (__s32((__s8_32(ord($__astroCompiler_M[$t1])))) < __s32(4294967232));
if ($t2) { break 2; }
} while (false);
do {
do {
$l4 = (($l2 < $l1)) ? $l2 : $l1;
$t3 = ($l4 < 4);
if ($t3) { break 1; }
C7249::f7249(($l3 + 8) & 0xFFFFFFFF, $l0, $l4);
$t4 = $l3 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$l6 = $l5 & 536870908;
$l1 = (0 - $l6) & 0xFFFFFFFF;
$t5 = $l3 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C7339::f7339($l2, ($l2 + (unpack('V', $__astroCompiler_M, $t9)[1])) & 0xFFFFFFFF);
$l0 = $t10;
$l2 = $l9;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t11 = $l1;
if ($t11) { break 1; }
$l2 = (($l5 & 3) << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l9 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = ($l2 === 0);
if ($t12) { break 2; }
$t13 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$l10 = (((((((($l9 & 1077952576) + 2139062080) & 0xFFFFFFFF) | ($l9 ^ 4294967295)) ^ 4294967295) >> (7 & 31)) & 16843009) + $l10) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = C7339::f7339($l8, ($l8 + $l7) & 0xFFFFFFFF);
$l2 = ($l4 - (((($l0 + ((__mul32($l10, 16843009)) >> (24 & 31))) & 0xFFFFFFFF) + $t14) & 0xFFFFFFFF)) & 0xFFFFFFFF;
break 4;
} while (false);
$t15 = (($l2 + 4) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l10 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = (((((($l10 & 1077952576) + 2139062080) & 0xFFFFFFFF) | ($l10 ^ 4294967295)) ^ 4294967295) >> (7 & 31)) & 16843009;
$l10 = unpack('V', $__astroCompiler_M, $t16)[1];
$t18 = (($l2 + 8) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ($t17 + ((((((($l10 & 1077952576) + 2139062080) & 0xFFFFFFFF) | ($l10 ^ 4294967295)) ^ 4294967295) >> (7 & 31)) & 16843009)) & 0xFFFFFFFF;
$l10 = unpack('V', $__astroCompiler_M, $t18)[1];
$t20 = (($l2 + 12) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ($t19 + ((((((($l10 & 1077952576) + 2139062080) & 0xFFFFFFFF) | ($l10 ^ 4294967295)) ^ 4294967295) >> (7 & 31)) & 16843009)) & 0xFFFFFFFF;
$l10 = unpack('V', $__astroCompiler_M, $t20)[1];
$l0 = (((__mul32((($t21 + ((((((($l10 & 1077952576) + 2139062080) & 0xFFFFFFFF) | ($l10 ^ 4294967295)) ^ 4294967295) >> (7 & 31)) & 16843009)) & 0xFFFFFFFF), 16843009)) >> (24 & 31)) + $l0) & 0xFFFFFFFF;
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = C7267::f7267($l0, ($l0 + $l4) & 0xFFFFFFFF);
$l2 = $t22;
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
