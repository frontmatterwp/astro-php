<?php
namespace AstroPHP\Internal\Generated;
final class C50 {
public static function f50($l0, $l1) {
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
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$l4 = ($l3 + (__mul32($l1, 24))) & 0xFFFFFFFF;
$l1 = ($l3 + 24) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l1;
$l1 = $l3;
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t3 = $l1 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
C1615::f1615($l2, ($l1 + 8) & 0xFFFFFFFF);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l1 === 0);
if ($t6) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C11::f11($l0, $l3);
$l6 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l6;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t8 = $l6;
if ($t8) { continue 1; }
break;
}
} while (false);
$l1 = ($l5 + ((($l5 === $l4)) ? 0 : 24)) & 0xFFFFFFFF;
$l3 = $l5;
$t9 = ($l5 !== $l4);
if ($t9) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
