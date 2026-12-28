<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C182 {
public static function f182($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = ((((($l1 > 29)) ? (($l1 + 4294967266) & 0xFFFFFFFF) : 26) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 20; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 7; } elseif ($t1 === 8) { break 8; } elseif ($t1 === 9) { break 9; } elseif ($t1 === 10) { break 20; } elseif ($t1 === 11) { break 20; } elseif ($t1 === 12) { break 20; } elseif ($t1 === 13) { break 20; } elseif ($t1 === 14) { break 10; } elseif ($t1 === 15) { break 11; } elseif ($t1 === 16) { break 12; } elseif ($t1 === 17) { break 13; } elseif ($t1 === 18) { break 14; } elseif ($t1 === 19) { break 15; } elseif ($t1 === 20) { break 16; } elseif ($t1 === 21) { break 17; } elseif ($t1 === 22) { break 18; } elseif ($t1 === 23) { break 19; } else { break 20; }
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
C279::f279(($l0 + 12) & 0xFFFFFFFF);
return;
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
C279::f279(($l0 + 12) & 0xFFFFFFFF);
return;
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
C279::f279(($l0 + 12) & 0xFFFFFFFF);
return;
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
C279::f279(($l0 + 12) & 0xFFFFFFFF);
return;
} while (false);
do {
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 1; }
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { break 1; }
C279::f279(($l1 + 4) & 0xFFFFFFFF);
C279::f279(($l1 + 12) & 0xFFFFFFFF);
} while (false);
C279::f279(($l1 + 32) & 0xFFFFFFFF);
C279::f279(($l1 + 40) & 0xFFFFFFFF);
do {
$t7 = $l1 + 20; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 0);
if ($t8) { break 1; }
C279::f279(($l1 + 24) & 0xFFFFFFFF);
} while (false);
C70::f70($l1, 52, 4);
return;
} while (false);
C280::f280(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C280::f280(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C281::f281(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C260::f260(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l2 = unpack('V', $__astroCompiler_M, $t9)[1];
$l1 = $l2;
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
$l0 = $l3;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l1 === 0);
if ($t11) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
C279::f279($l0);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = ($l2 === 0);
if ($t12) { break 7; }
C157::f157($l3, 4, ($l2 << (3 & 31)) & 0xFFFFFFFF);
return;
} while (false);
C259::f259(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C280::f280(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C280::f280(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C280::f280(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C280::f280(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t13 = $l1;
if ($t13 === 0) { break 11; } elseif ($t13 === 1) { break 11; } elseif ($t13 === 2) { break 11; } elseif ($t13 === 3) { break 11; } elseif ($t13 === 4) { break 11; } elseif ($t13 === 5) { break 11; } elseif ($t13 === 6) { break 11; } elseif ($t13 === 7) { break 11; } elseif ($t13 === 8) { break 11; } elseif ($t13 === 9) { break 2; } elseif ($t13 === 10) { break 11; } elseif ($t13 === 11) { break 11; } elseif ($t13 === 12) { break 11; } elseif ($t13 === 13) { break 11; } elseif ($t13 === 14) { break 11; } elseif ($t13 === 15) { break 11; } elseif ($t13 === 16) { break 3; } elseif ($t13 === 17) { break 4; } elseif ($t13 === 18) { break 11; } elseif ($t13 === 19) { break 5; } elseif ($t13 === 20) { break 6; } elseif ($t13 === 21) { break 7; } elseif ($t13 === 22) { break 8; } elseif ($t13 === 23) { break 9; } elseif ($t13 === 24) { break 11; } elseif ($t13 === 25) { break 11; } elseif ($t13 === 26) { break 11; } elseif ($t13 === 27) { break 11; } elseif ($t13 === 28) { break 10; } else { break 1; }
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
C282::f282(($l0 + 12) & 0xFFFFFFFF);
return;
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C283::f283(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C283::f283(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C284::f284(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C284::f284(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C284::f284(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C284::f284(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C279::f279(($l0 + 4) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
