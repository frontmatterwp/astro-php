<?php
namespace AstroPHP\Internal\Generated;
final class C47 {
public static function f47($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l1 = $l1;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l1 = $l1;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = ($l3 === 1);
if ($t1) { break 1; }
do {
$t2 = $l3;
if ($t2 === 0) { break 6; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 5; } else { break 6; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
do {
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l3 === 0);
if ($t5) { break 1; }
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = ((unpack('V', $__astroPHP_M, $t6)[1]) + 8) & 0xFFFFFFFF;
$l3 = ($l3 << (5 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C14::f14($l0, $l1);
C47::f47($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
$l5 = ($l3 + 4294967264) & 0xFFFFFFFF;
$l3 = $l5;
$t7 = $l5;
if ($t7) { continue 1; }
break;
}
} while (false);
$t8 = $l4 + 24; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 4; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
C46::f46($l0, unpack('V', $__astroPHP_M, $t10)[1]);
break 2;
} while (false);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
C47::f47($l0, ($l1 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
