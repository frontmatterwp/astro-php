<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7305 {
public static function f7305($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = ($l1 < 4);
if ($t0) { break 1; }
C7249::f7249(($l2 + 8) & 0xFFFFFFFF, $l0, $l1);
$t1 = $l2 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = $l3 & 536870908;
$l5 = (0 - $l4) & 0xFFFFFFFF;
$t2 = $l2 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C7339::f7339($l0, ($l0 + (unpack('V', $__astroCompiler_M, $t6)[1])) & 0xFFFFFFFF);
$l9 = $t7;
$l0 = $l8;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t8 = $l5;
if ($t8) { break 1; }
$l0 = (($l3 & 3) << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l8 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = ($l0 === 0);
if ($t9) { break 2; }
$t10 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l8 = unpack('V', $__astroCompiler_M, $t10)[1];
$l10 = (((((((($l8 & 1077952576) + 2139062080) & 0xFFFFFFFF) | ($l8 ^ 4294967295)) ^ 4294967295) >> (7 & 31)) & 16843009) + $l10) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = C7339::f7339($l7, ($l7 + $l6) & 0xFFFFFFFF);
$l0 = ($l1 - (((($l9 + ((__mul32($l10, 16843009)) >> (24 & 31))) & 0xFFFFFFFF) + $t11) & 0xFFFFFFFF)) & 0xFFFFFFFF;
break 4;
} while (false);
$t12 = (($l0 + 4) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l10 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (((((($l10 & 1077952576) + 2139062080) & 0xFFFFFFFF) | ($l10 ^ 4294967295)) ^ 4294967295) >> (7 & 31)) & 16843009;
$l10 = unpack('V', $__astroCompiler_M, $t13)[1];
$t15 = (($l0 + 8) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ($t14 + ((((((($l10 & 1077952576) + 2139062080) & 0xFFFFFFFF) | ($l10 ^ 4294967295)) ^ 4294967295) >> (7 & 31)) & 16843009)) & 0xFFFFFFFF;
$l10 = unpack('V', $__astroCompiler_M, $t15)[1];
$t17 = (($l0 + 12) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ($t16 + ((((((($l10 & 1077952576) + 2139062080) & 0xFFFFFFFF) | ($l10 ^ 4294967295)) ^ 4294967295) >> (7 & 31)) & 16843009)) & 0xFFFFFFFF;
$l10 = unpack('V', $__astroCompiler_M, $t17)[1];
$l9 = (((__mul32((($t18 + ((((((($l10 & 1077952576) + 2139062080) & 0xFFFFFFFF) | ($l10 ^ 4294967295)) ^ 4294967295) >> (7 & 31)) & 16843009)) & 0xFFFFFFFF), 16843009)) >> (24 & 31)) + $l9) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = C7267::f7267($l0, ($l0 + $l1) & 0xFFFFFFFF);
$l0 = $t19;
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
