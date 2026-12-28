<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7303 {
public static function f7303($l0, $l1) {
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
$l3 = 0;
do {
$t0 = ($l1 < 4);
if ($t0) { break 1; }
C7249::f7249(($l2 + 8) & 0xFFFFFFFF, $l0, ($l1 + 4294967293) & 0xFFFFFFFF);
$t1 = $l2 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 24; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t7 = $l0;
if ($t7) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t8 = ($l6 === 0);
if ($t8) { break 1; }
$l8 = (($l6 < 63)) ? $l6 : 63;
$l0 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$l9 = ($l1 + $l0) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = ($l0 === 0);
if ($t9) { break 3; }
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l10 = (unpack('V', $__astroCompiler_M, $t10)[1]) ^ 4042322160;
$l7 = (((((((($l10 & 1886417008) + 2139062128) & 0xFFFFFFFF) | $l10) ^ 4294967295) >> (7 & 31)) & 16843009) + $l7) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l4 === 0);
if ($t11) { break 6; }
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t12 = $l5; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l3 = ($l3 + ((int)(((ord($__astroCompiler_M[$t12])) > 239)))) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l6 - $l8) & 0xFFFFFFFF;
$l3 = (((__mul32($l7, 16843009)) >> (24 & 31)) + $l3) & 0xFFFFFFFF;
$l1 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t13 = $l7; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l3 = ($l3 + ((int)(((ord($__astroCompiler_M[$t13])) > 239)))) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
