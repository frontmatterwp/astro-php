<?php
namespace AstroValidation;
function f1677($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1702($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1678($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
f1617($l0, ($l1 + 32) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1679($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
f1621($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1680($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1621($l0, ($l1 + 8) & 0xFFFFFFFF);
f1617($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1681($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
f1618($l0, unpack('V', $__hbM, $t8)[1]);
do {
$t9 = $l1 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t11 = $l0 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = ($l2 - (unpack('V', $__hbM, $t11)[1])) & 0xFFFFFFFF;
$t12 = $l0 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ($l2 < (unpack('V', $__hbM, $t12)[1]));
if ($t13) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t14 = $l0 + 16; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l1; $t16 = ((unpack('V', $__hbM, $t14)[1]) + $l2) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
}

function f1682($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
f1741($l0, ($l1 + 32) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1683($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } else { break 1; }
} while (false);
f1667($l0, $l2);
return;
} while (false);
f1695($l0, $l2);
}

function f1684($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 4; } elseif ($t2 === 5) { break 5; } else { break 1; }
} while (false);
f1615($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
return;
} while (false);
f1662($l0, $l2);
return;
} while (false);
f1646($l0, $l2);
}

function f1685($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = __mul32((unpack('V', $__hbM, $t8)[1]), 36);
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
f1754($l0, $l3);
$l2 = ($l2 + 4294967260) & 0xFFFFFFFF;
$l3 = ($l3 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l3; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1686($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 36; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1616($l0, $l2);
} while (false);
f1621($l0, ($l1 + 40) & 0xFFFFFFFF);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1687($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 36; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1616($l0, $l2);
} while (false);
$t10 = $l1 + 44; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = __mul32((unpack('V', $__hbM, $t10)[1]), 24);
$t11 = $l1 + 40; if ($t11 + 4 > $__hbN) __oob($t11);
$l3 = unpack('V', $__hbM, $t11)[1];
do {
while (true) {
$t12 = ($l2 === 0);
if ($t12) { break 2; }
f1757($l0, $l3);
$l2 = ($l2 + 4294967272) & 0xFFFFFFFF;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 56; if ($t13 + 4 > $__hbN) __oob($t13);
f1633($l0, unpack('V', $__hbM, $t13)[1]);
do {
$t14 = $l1 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t16 = $l0 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = ($l2 - (unpack('V', $__hbM, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l2 < (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t19 = $l0 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l3; $t21 = ((unpack('V', $__hbM, $t19)[1]) + $l2) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
}

function f1688($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
f1732($l0, ($l1 + 36) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1689($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$l2 = ($l1 + 12) & 0xFFFFFFFF;
do {
do {
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) !== 1);
if ($t9) { break 1; }
f1615($l0, $l2);
break 2;
} while (false);
f1615($l0, $l2);
} while (false);
do {
$t10 = $l1 + 44; if ($t10 + 1 > $__hbN) __oob($t10);
$l2 = ord($__hbM[$t10]);
$t11 = ($l2 === 2);
if ($t11) { break 1; }
$t12 = f2547(($l1 + 44) & 0xFFFFFFFF);
$t13 = $l1 + 48; if ($t13 + 4 > $__hbN) __oob($t13);
$l3 = unpack('V', $__hbM, $t13)[1];
do {
$t14 = (($l2 & 1) === 0);
if ($t14) { break 1; }
f1641($l0, $l3);
break 2;
} while (false);
f1689($l0, $l3);
} while (false);
do {
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = ($l2 - (unpack('V', $__hbM, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l2 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t20 = $l0 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l1; $t22 = ((unpack('V', $__hbM, $t20)[1]) + $l2) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
}

function f1690($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l3 = ($l1 + 8) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l3);
break 2;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l3; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
do {
$t16 = $l1 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = unpack('V', $__hbM, $t16)[1];
$t17 = ($l2 === 0);
if ($t17) { break 1; }
$l3 = ($l1 + 12) & 0xFFFFFFFF;
do {
$t18 = $l0 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$l2 = ($l2 - (unpack('V', $__hbM, $t18)[1])) & 0xFFFFFFFF;
$t19 = $l0 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ($l2 < (unpack('V', $__hbM, $t19)[1]));
if ($t20) { break 1; }
f1711($l0, $l3);
break 2;
} while (false);
$t21 = $l0 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l3; $t23 = ((unpack('V', $__hbM, $t21)[1]) + $l2) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
f1641($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t24 = $l1 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
$l2 = unpack('V', $__hbM, $t24)[1];
$t25 = ($l2 === 0);
if ($t25) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t26 = $l0 + 8; if ($t26 + 4 > $__hbN) __oob($t26);
$l2 = ($l2 - (unpack('V', $__hbM, $t26)[1])) & 0xFFFFFFFF;
$t27 = $l0 + 12; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = ($l2 < (unpack('V', $__hbM, $t27)[1]));
if ($t28) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t29 = $l0 + 16; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l1; $t31 = ((unpack('V', $__hbM, $t29)[1]) + $l2) & 0xFFFFFFFF; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
}

function f1691($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
$t8 = $l1 + 40; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
do {
do {
do {
do {
$t9 = $l1 + 36; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ord($__hbM[$t9]);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 3; } else { break 1; }
} while (false);
f1720($l0, $l2);
break 3;
} while (false);
f1615($l0, $l2);
break 2;
} while (false);
f1749($l0, $l2);
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l1; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1692($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = $l2;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 4; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 4; } elseif ($t1 === 10) { break 4; } elseif ($t1 === 11) { break 4; } elseif ($t1 === 12) { break 4; } elseif ($t1 === 13) { break 4; } elseif ($t1 === 14) { break 4; } elseif ($t1 === 15) { break 4; } elseif ($t1 === 16) { break 4; } elseif ($t1 === 17) { break 4; } elseif ($t1 === 18) { break 4; } elseif ($t1 === 19) { break 4; } elseif ($t1 === 20) { break 4; } elseif ($t1 === 21) { break 4; } elseif ($t1 === 22) { break 4; } elseif ($t1 === 23) { break 4; } elseif ($t1 === 24) { break 4; } elseif ($t1 === 25) { break 4; } elseif ($t1 === 26) { break 4; } elseif ($t1 === 27) { break 4; } elseif ($t1 === 28) { break 4; } elseif ($t1 === 29) { break 4; } elseif ($t1 === 30) { break 4; } elseif ($t1 === 31) { break 4; } elseif ($t1 === 32) { break 4; } elseif ($t1 === 33) { break 4; } elseif ($t1 === 34) { break 4; } elseif ($t1 === 35) { break 4; } elseif ($t1 === 36) { break 4; } elseif ($t1 === 37) { break 4; } elseif ($t1 === 38) { break 4; } elseif ($t1 === 39) { break 4; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 4; } elseif ($t1 === 49) { break 4; } elseif ($t1 === 50) { break 4; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 2; } elseif ($t1 === 65) { break 3; } else { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
f1615($l0, unpack('V', $__hbM, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
f1615($l0, unpack('V', $__hbM, $t3)[1]);
return;
} while (false);
do {
do {
$t4 = $l2;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 2; } elseif ($t4 === 4) { break 2; } elseif ($t4 === 5) { break 2; } elseif ($t4 === 6) { break 2; } elseif ($t4 === 7) { break 2; } elseif ($t4 === 8) { break 2; } elseif ($t4 === 9) { break 2; } elseif ($t4 === 10) { break 2; } elseif ($t4 === 11) { break 2; } elseif ($t4 === 12) { break 2; } elseif ($t4 === 13) { break 2; } elseif ($t4 === 14) { break 2; } elseif ($t4 === 15) { break 2; } elseif ($t4 === 16) { break 2; } elseif ($t4 === 17) { break 2; } elseif ($t4 === 18) { break 2; } elseif ($t4 === 19) { break 2; } elseif ($t4 === 20) { break 2; } elseif ($t4 === 21) { break 2; } elseif ($t4 === 22) { break 2; } elseif ($t4 === 23) { break 2; } elseif ($t4 === 24) { break 2; } elseif ($t4 === 25) { break 2; } elseif ($t4 === 26) { break 2; } elseif ($t4 === 27) { break 2; } elseif ($t4 === 28) { break 2; } elseif ($t4 === 29) { break 2; } elseif ($t4 === 30) { break 2; } elseif ($t4 === 31) { break 2; } elseif ($t4 === 32) { break 2; } elseif ($t4 === 33) { break 2; } elseif ($t4 === 34) { break 2; } elseif ($t4 === 35) { break 2; } elseif ($t4 === 36) { break 2; } elseif ($t4 === 37) { break 2; } elseif ($t4 === 38) { break 2; } elseif ($t4 === 39) { break 2; } elseif ($t4 === 40) { break 1; } elseif ($t4 === 41) { break 1; } elseif ($t4 === 42) { break 1; } elseif ($t4 === 43) { break 1; } elseif ($t4 === 44) { break 1; } elseif ($t4 === 45) { break 1; } elseif ($t4 === 46) { break 1; } elseif ($t4 === 47) { break 1; } elseif ($t4 === 48) { break 2; } elseif ($t4 === 49) { break 2; } elseif ($t4 === 50) { break 2; } else { break 1; }
} while (false);
f2988(1100148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1617($l0, $l1);
}

function f1693($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1614($l0, ($l1 + 8) & 0xFFFFFFFF);
f1734($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t8 = $l1 + 32; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1637($l0, $l2);
} while (false);
do {
$t10 = $l1 + 36; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
f1617($l0, $l2);
} while (false);
do {
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = ($l2 - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l2 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1; $t19 = ((unpack('V', $__hbM, $t17)[1]) + $l2) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
}

function f1694($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
do {
do {
do {
do {
do {
$t9 = $l1 + 8; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ord($__hbM[$t9]);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 3; } elseif ($t10 === 3) { break 4; } else { break 1; }
} while (false);
f1615($l0, $l2);
break 4;
} while (false);
f1712($l0, $l2);
break 3;
} while (false);
f1713($l0, $l2);
break 2;
} while (false);
f1714($l0, $l2);
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l1; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1695($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
f1615($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1696($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$t10 = $l1 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l3 = ((unpack('V', $__hbM, $t10)[1]) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
$t11 = ($l3 === 0);
if ($t11) { break 2; }
$t12 = $l2 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l4 = unpack('V', $__hbM, $t12)[1];
do {
do {
do {
$t13 = $l2; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = ord($__hbM[$t13]);
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 2; } else { break 1; }
} while (false);
f1748($l0, $l4);
break 2;
} while (false);
f1750($l0, $l4);
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1615($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t15 = $l1 + 56; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
f1716($l0, $l2);
} while (false);
do {
$t17 = $l1 + 4; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = unpack('V', $__hbM, $t17)[1];
$t18 = ($l2 === 0);
if ($t18) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t19 = $l0 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$l2 = ($l2 - (unpack('V', $__hbM, $t19)[1])) & 0xFFFFFFFF;
$t20 = $l0 + 12; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = ($l2 < (unpack('V', $__hbM, $t20)[1]));
if ($t21) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t22 = $l0 + 16; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l3; $t24 = ((unpack('V', $__hbM, $t22)[1]) + $l2) & 0xFFFFFFFF; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
} while (false);
}

function f1697($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 255);
if ($t9) { break 1; }
f1746($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
f1615($l0, ($l1 + 44) & 0xFFFFFFFF);
do {
$t10 = $l1 + 76; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
f1716($l0, $l2);
} while (false);
do {
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = ($l2 - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l2 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1; $t19 = ((unpack('V', $__hbM, $t17)[1]) + $l2) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
}

function f1698($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = ($l2 !== 65);
if ($t1) { break 1; }
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
f1710($l0, unpack('V', $__hbM, $t2)[1], $l1);
return;
} while (false);
do {
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = ($l3 - (unpack('V', $__hbM, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ($l3 < (unpack('V', $__hbM, $t6)[1]));
if ($t7) { break 1; }
f1711($l0, $l1);
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$l2 = ord($__hbM[$t8]);
break 2;
} while (false);
$t9 = $l0 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l1; $t11 = ((unpack('V', $__hbM, $t9)[1]) + $l3) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
do {
do {
do {
do {
do {
do {
$l2 = $l2 & 255;
$t12 = $l2;
if ($t12 === 0) { break 5; } elseif ($t12 === 1) { break 5; } elseif ($t12 === 2) { break 5; } elseif ($t12 === 3) { break 5; } elseif ($t12 === 4) { break 5; } elseif ($t12 === 5) { break 5; } elseif ($t12 === 6) { break 5; } elseif ($t12 === 7) { break 5; } elseif ($t12 === 8) { break 5; } elseif ($t12 === 9) { break 5; } elseif ($t12 === 10) { break 5; } elseif ($t12 === 11) { break 5; } elseif ($t12 === 12) { break 5; } elseif ($t12 === 13) { break 5; } elseif ($t12 === 14) { break 5; } elseif ($t12 === 15) { break 5; } elseif ($t12 === 16) { break 5; } elseif ($t12 === 17) { break 5; } elseif ($t12 === 18) { break 5; } elseif ($t12 === 19) { break 5; } elseif ($t12 === 20) { break 5; } elseif ($t12 === 21) { break 5; } elseif ($t12 === 22) { break 5; } elseif ($t12 === 23) { break 5; } elseif ($t12 === 24) { break 5; } elseif ($t12 === 25) { break 5; } elseif ($t12 === 26) { break 5; } elseif ($t12 === 27) { break 5; } elseif ($t12 === 28) { break 5; } elseif ($t12 === 29) { break 5; } elseif ($t12 === 30) { break 5; } elseif ($t12 === 31) { break 5; } elseif ($t12 === 32) { break 5; } elseif ($t12 === 33) { break 5; } elseif ($t12 === 34) { break 5; } elseif ($t12 === 35) { break 5; } elseif ($t12 === 36) { break 5; } elseif ($t12 === 37) { break 5; } elseif ($t12 === 38) { break 5; } elseif ($t12 === 39) { break 5; } elseif ($t12 === 40) { break 1; } elseif ($t12 === 41) { break 1; } elseif ($t12 === 42) { break 1; } elseif ($t12 === 43) { break 1; } elseif ($t12 === 44) { break 1; } elseif ($t12 === 45) { break 1; } elseif ($t12 === 46) { break 1; } elseif ($t12 === 47) { break 1; } elseif ($t12 === 48) { break 5; } elseif ($t12 === 49) { break 5; } elseif ($t12 === 50) { break 5; } elseif ($t12 === 51) { break 1; } elseif ($t12 === 52) { break 1; } elseif ($t12 === 53) { break 1; } elseif ($t12 === 54) { break 1; } elseif ($t12 === 55) { break 1; } elseif ($t12 === 56) { break 1; } elseif ($t12 === 57) { break 1; } elseif ($t12 === 58) { break 1; } elseif ($t12 === 59) { break 1; } elseif ($t12 === 60) { break 1; } elseif ($t12 === 61) { break 1; } elseif ($t12 === 62) { break 1; } elseif ($t12 === 63) { break 1; } elseif ($t12 === 64) { break 2; } elseif ($t12 === 65) { break 3; } elseif ($t12 === 66) { break 4; } else { break 5; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
f1672($l0, unpack('V', $__hbM, $t13)[1], $l1);
break 4;
} while (false);
$t14 = $l1 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
f1670($l0, unpack('V', $__hbM, $t14)[1]);
break 3;
} while (false);
$t15 = $l1 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
f1687($l0, unpack('V', $__hbM, $t15)[1]);
break 2;
} while (false);
do {
do {
$t16 = $l2;
if ($t16 === 0) { break 2; } elseif ($t16 === 1) { break 2; } elseif ($t16 === 2) { break 2; } elseif ($t16 === 3) { break 2; } elseif ($t16 === 4) { break 2; } elseif ($t16 === 5) { break 2; } elseif ($t16 === 6) { break 2; } elseif ($t16 === 7) { break 2; } elseif ($t16 === 8) { break 2; } elseif ($t16 === 9) { break 2; } elseif ($t16 === 10) { break 2; } elseif ($t16 === 11) { break 2; } elseif ($t16 === 12) { break 2; } elseif ($t16 === 13) { break 2; } elseif ($t16 === 14) { break 2; } elseif ($t16 === 15) { break 2; } elseif ($t16 === 16) { break 2; } elseif ($t16 === 17) { break 2; } elseif ($t16 === 18) { break 2; } elseif ($t16 === 19) { break 2; } elseif ($t16 === 20) { break 2; } elseif ($t16 === 21) { break 2; } elseif ($t16 === 22) { break 2; } elseif ($t16 === 23) { break 2; } elseif ($t16 === 24) { break 2; } elseif ($t16 === 25) { break 2; } elseif ($t16 === 26) { break 2; } elseif ($t16 === 27) { break 2; } elseif ($t16 === 28) { break 2; } elseif ($t16 === 29) { break 2; } elseif ($t16 === 30) { break 2; } elseif ($t16 === 31) { break 2; } elseif ($t16 === 32) { break 2; } elseif ($t16 === 33) { break 2; } elseif ($t16 === 34) { break 2; } elseif ($t16 === 35) { break 2; } elseif ($t16 === 36) { break 2; } elseif ($t16 === 37) { break 2; } elseif ($t16 === 38) { break 2; } elseif ($t16 === 39) { break 2; } elseif ($t16 === 40) { break 1; } elseif ($t16 === 41) { break 1; } elseif ($t16 === 42) { break 1; } elseif ($t16 === 43) { break 1; } elseif ($t16 === 44) { break 1; } elseif ($t16 === 45) { break 1; } elseif ($t16 === 46) { break 1; } elseif ($t16 === 47) { break 1; } elseif ($t16 === 48) { break 2; } elseif ($t16 === 49) { break 2; } elseif ($t16 === 50) { break 2; } else { break 1; }
} while (false);
f2988(1100100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t17 = $l1 + 4; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = unpack('V', $__hbM, $t17)[1];
$t18 = ($l2 === 0);
if ($t18) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t19 = $l0 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$l2 = ($l2 - (unpack('V', $__hbM, $t19)[1])) & 0xFFFFFFFF;
$t20 = $l0 + 12; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = ($l2 < (unpack('V', $__hbM, $t20)[1]));
if ($t21) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t22 = $l0 + 16; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l1; $t24 = ((unpack('V', $__hbM, $t22)[1]) + $l2) & 0xFFFFFFFF; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
} while (false);
}

function f1699($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = ($l2 === 34);
if ($t1) { break 1; }
do {
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 1; }
do {
$t4 = $l0 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = ($l3 - (unpack('V', $__hbM, $t4)[1])) & 0xFFFFFFFF;
$t5 = $l0 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ($l3 < (unpack('V', $__hbM, $t5)[1]));
if ($t6) { break 1; }
f1711($l0, $l1);
$t7 = $l1 + 8; if ($t7 + 1 > $__hbN) __oob($t7);
$l2 = ord($__hbM[$t7]);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1; $t10 = ((unpack('V', $__hbM, $t8)[1]) + $l3) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
do {
$t11 = (($l2 & 255) === 31);
if ($t11) { break 1; }
f1660($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t12 = $l1 + 20; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = __mul32((unpack('V', $__hbM, $t12)[1]), 88);
$t13 = $l1 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$l3 = unpack('V', $__hbM, $t13)[1];
do {
while (true) {
$t14 = ($l2 === 0);
if ($t14) { break 2; }
f1715($l0, $l3);
$l2 = ($l2 + 4294967208) & 0xFFFFFFFF;
$l3 = ($l3 + 88) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t15 = $l1 + 60; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = ((ord($__hbM[$t15])) === 2);
if ($t16) { break 1; }
f1615($l0, ($l1 + 32) & 0xFFFFFFFF);
} while (false);
do {
$t17 = $l1 + 64; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = unpack('V', $__hbM, $t17)[1];
$t18 = ($l2 === 0);
if ($t18) { break 1; }
f1716($l0, $l2);
} while (false);
$t19 = $l1 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$l2 = unpack('V', $__hbM, $t19)[1];
$t20 = ($l2 === 0);
if ($t20) { break 2; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t21 = $l0 + 8; if ($t21 + 4 > $__hbN) __oob($t21);
$l2 = ($l2 - (unpack('V', $__hbM, $t21)[1])) & 0xFFFFFFFF;
$t22 = $l0 + 12; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = ($l2 < (unpack('V', $__hbM, $t22)[1]));
if ($t23) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t24 = $l0 + 16; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l3; $t26 = ((unpack('V', $__hbM, $t24)[1]) + $l2) & 0xFFFFFFFF; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
return;
} while (false);
$t27 = $l1 + 12; if ($t27 + 4 > $__hbN) __oob($t27);
f1710($l0, unpack('V', $__hbM, $t27)[1], $l1);
} while (false);
}

function f1700($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1701($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
f1692($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
f1616($l0, $l2);
} while (false);
do {
$t2 = $l1 + 20; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 1; }
f1639($l0, $l2);
} while (false);
$t4 = $l1 + 24; if ($t4 + 4 > $__hbN) __oob($t4);
f1640($l0, unpack('V', $__hbM, $t4)[1]);
do {
$t5 = $l1 + 28; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l1 === 0);
if ($t6) { break 1; }
f1637($l0, $l1);
} while (false);
}

function f1702($l0, $l1) {
global $__hbM, $__hbN;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 6; }
} while (false);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
f1615($l0, unpack('V', $__hbM, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
f1679($l0, unpack('V', $__hbM, $t3)[1]);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
f1679($l0, unpack('V', $__hbM, $t4)[1]);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
f1646($l0, unpack('V', $__hbM, $t5)[1]);
return;
} while (false);
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1680($l0, unpack('V', $__hbM, $t6)[1]);
return;
} while (false);
f1683($l0, $l1);
}

function f1703($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
do {
$t3 = $l1; if ($t3 + 1 > $__hbN) __oob($t3);
$l0 = ord($__hbM[$t3]);
$t4 = ($l0 <= 191);
if ($t4) { break 1; }
$t5 = $l6; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = (($l0 > 223)) ? 2 : 1;
$l8 = ((unpack('V', $__hbM, $t5)[1]) + $l7) & 0xFFFFFFFF;
$t6 = $l6; $t7 = $l8; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 12; $t9 = $l8; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 8; $t11 = ($l3 + (($l7 + ((int)(($l0 > 239)))) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f1704($l5, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f1704($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
f1717($l0);
} while (false);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = (((unpack('V', $__hbM, $t3)[1]) + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l0 + 8; $t8 = ($l2 + 1) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
}

function f1705($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 92; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f2793(unpack('V', $__hbM, $t8)[1]);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = f2540($l1);
} while (false);
do {
$t12 = $l1 + 40; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ((unpack('V', $__hbM, $t12)[1]) === 0);
if ($t13) { break 1; }
f1615($l0, ($l1 + 32) & 0xFFFFFFFF);
} while (false);
f1718($l0, ($l1 + 52) & 0xFFFFFFFF);
f1719($l0, ($l1 + 68) & 0xFFFFFFFF);
do {
$t14 = $l1 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t16 = $l0 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = ($l2 - (unpack('V', $__hbM, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l2 < (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t19 = $l0 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l1; $t21 = ((unpack('V', $__hbM, $t19)[1]) + $l2) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
}

function f1706($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f2769(($l1 + 4) & 0xFFFFFFFF, 16, 0, 8, 8);
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) !== 1);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l2, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l1 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = $l0 + 8; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 4; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f1707($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 4; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 12; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 8; $t5 = ($l4 + 4) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
do {
do {
do {
do {
$t6 = ($l1 < 32);
if ($t6) { break 1; }
$t7 = f2808($l0, 16);
$l3 = $t7;
$t8 = $l3;
if ($t8) { break 2; }
$l5 = $l0;
break 3;
} while (false);
f1703(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, 0);
break 3;
} while (false);
f1703(($l4 + 8) & 0xFFFFFFFF, $l0, $l3, 0);
$l1 = ($l1 - $l3) & 0xFFFFFFFF;
$l5 = ($l0 + $l3) & 0xFFFFFFFF;
} while (false);
$l6 = ($l5 + ($l1 & 4294967264)) & 0xFFFFFFFF;
while (true) {
do {
$t9 = ($l5 < $l6);
if ($t9) { break 1; }
$l3 = $l1 & 31;
$t10 = ($l3 === 0);
if ($t10) { break 3; }
f1703(($l4 + 8) & 0xFFFFFFFF, $l5, $l3, ($l5 - $l0) & 0xFFFFFFFF);
break 3;
} while (false);
$l3 = 0;
do {
while (true) {
$t11 = ($l3 === 32);
if ($t11) { break 2; }
$l2 = ($l5 + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t12 = $l2; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = (__s32((__s8_32(ord($__hbM[$t12])))) > __s32(4294967295));
if ($t13) { continue 1; }
break;
}
f1703(($l4 + 8) & 0xFFFFFFFF, $l5, 32, ($l5 - $l0) & 0xFFFFFFFF);
} while (false);
$l5 = ($l5 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f1708($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1706(($l3 + 12) & 0xFFFFFFFF);
$t0 = $l3 + 24; $t1 = 0; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
f1704(($l3 + 12) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
f1707($l1, $l2, ($l3 + 12) & 0xFFFFFFFF, 0);
do {
$t2 = $l3 + 20; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 1);
if ($t3) { break 1; }
$t4 = $l3 + 20; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
} while (false);
$t6 = $l3 + 20; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 8; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 12; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1709($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l0 + 16; $t3 = 0; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0 + 8; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 4; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 12; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
$t12 = $l0; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
}

