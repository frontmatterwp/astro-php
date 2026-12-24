<?php
namespace AstroPHP\Internal\Generated;
final class C48 {
public static function f48($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } else { break 4; }
} while (false);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l4 === 0);
if ($t4) { break 1; }
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = ((unpack('V', $__astroPHP_M, $t5)[1]) + 8) & 0xFFFFFFFF;
$l4 = ($l4 << (5 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C14::f14($l0, $l5);
C47::f47($l0, ($l5 + 8) & 0xFFFFFFFF);
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$l6 = ($l4 + 4294967264) & 0xFFFFFFFF;
$l4 = $l6;
$t6 = $l6;
if ($t6) { continue 1; }
break;
}
} while (false);
$t7 = $l3 + 24; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l5 === 0);
if ($t8) { break 3; }
C47::f47($l0, ($l5 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
C46::f46($l0, unpack('V', $__astroPHP_M, $t9)[1]);
break 2;
} while (false);
$t10 = $l1 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
C47::f47($l0, ($l5 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l5 + 16) & 0xFFFFFFFF);
} while (false);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
