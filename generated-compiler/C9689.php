<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9689 {
public static function f9689($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l1 + $l2) & 0xFFFFFFFF;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$l6 = 0;
$l7 = $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = ($l7 + $l0) & 0xFFFFFFFF;
$t1 = ($l8 === $l4);
if ($t1) { break 2; }
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t2 = $l8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l8 = ord($__astroCompiler_M[$t2]);
$t3 = $l8 + 1227864; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4 === 0) { break 5; } elseif ($t4 === 1) { break 6; } elseif ($t4 === 2) { break 3; } elseif ($t4 === 3) { break 4; } elseif ($t4 === 4) { continue 1; } else { break 5; }
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C9686::f9686(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, $l6, 1216304);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C7378::f7378($l5, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = 0;
return $s0;
} while (false);
$l8 = 1204956;
$l9 = 3;
break 5;
} while (false);
C3087::f3087(($l3 + 24) & 0xFFFFFFFF, $l1, $l2, $l6, ((($l6 + $l0) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF, 1216324);
$t8 = $l3 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l3 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C7378::f7378($l5, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
$t11 = C9673::f9673($l8, $l5);
break 5;
} while (false);
$l8 = 1216320;
break 2;
} while (false);
$l8 = 1216322;
} while (false);
$l9 = 2;
} while (false);
C3087::f3087(($l3 + 16) & 0xFFFFFFFF, $l1, $l2, $l6, ((($l6 + $l0) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF, 1216324);
$t12 = $l3 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = C7378::f7378($l5, unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1]);
$t15 = C7378::f7378($l5, $l8, $l9);
} while (false);
$l6 = ($l6 + $l0) & 0xFFFFFFFF;
$l7 = ($l7 + $l0) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
